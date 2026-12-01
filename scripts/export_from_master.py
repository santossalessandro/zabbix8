#!/usr/bin/env python3
"""
export_from_master.py — Exporta templates de um Zabbix 8.0 Master para a cascata GitOps.

Estrutura gerada:
  templates/
    ├── README.md
    ├── catalog.json
    ├── custom/.gitkeep
    └── <grupo-slug>/<template-slug>.yaml

Características:
  - Apenas biblioteca padrão do Python 3.8+ (zero dependências externas).
  - Remove a linha volátil `date:` do cabeçalho YAML para que o `git diff`
    só acuse alterações reais em templates.
  - Exportação concorrente configurável (--workers).
  - Gera catálogo determinístico (templates/catalog.json) e índice Markdown (templates/README.md).
  - Consulta completa ao Audit Log do Zabbix (Template + Item + Trigger + Graph +
    Discovery + Protótipos + Web Scenario + Dashboard + Value Map) com resolução de
    Nome Completo via `user.get`, Data/Hora exata, IP de origem e correlação por template.

Uso:
  export ZABBIX_MASTER_URL="http://127.0.0.1:8080/api_jsonrpc.php"
  export ZABBIX_MASTER_TOKEN="seu_token_api"
  python3 scripts/export_from_master.py --clean --show-audit
"""

from __future__ import annotations

import argparse
import concurrent.futures
import hashlib
import json
import os
import re
import ssl
import sys
import time
import unicodedata
import urllib.error
import urllib.request
from collections import defaultdict
from datetime import datetime
from pathlib import Path
from typing import Any, Dict, List, Optional, Set, Tuple


VOLATILE_DATE_RE = re.compile(r"^  date: [^\n]*\n", flags=re.MULTILINE)

# Códigos de resourcetype do Zabbix 7.0/8.0 ligados a Templates e seus objetos filhos
TEMPLATE_AUDIT_RESOURCE_TYPES: Dict[int, str] = {
    30: "Template",
    15: "Item/Discovery",
    13: "Trigger",
    6: "Graph",
    29: "Web Scenario",
    34: "Host Prototype",
    35: "Graph Prototype",
    36: "Item Prototype",
    37: "Trigger Prototype",
    38: "Template Group",
    47: "Template Dashboard",
    52: "Value Map",
}

AUDIT_ACTION_MAP: Dict[str, str] = {
    "0": "CREATE",
    "1": "UPDATE",
    "2": "DELETE",
}


def load_env_file(env_path: Path) -> Dict[str, str]:
    values: Dict[str, str] = {}
    if not env_path.is_file():
        return values
    for raw_line in env_path.read_text(encoding="utf-8", errors="ignore").splitlines():
        line = raw_line.strip()
        if not line or line.startswith("#") or "=" not in line:
            continue
        k, v = line.split("=", 1)
        k = k.strip()
        v = v.strip().strip('"').strip("'")
        values[k] = v
    return values


def slugify(text: str) -> str:
    normalized = unicodedata.normalize("NFKD", text)
    ascii_text = normalized.encode("ascii", "ignore").decode("ascii")
    ascii_text = ascii_text.lower()
    ascii_text = re.sub(r"[^a-z0-9]+", "-", ascii_text)
    ascii_text = re.sub(r"-{2,}", "-", ascii_text).strip("-")
    return ascii_text or "unnamed"


def sanitize_email_local(username: str) -> str:
    normalized = unicodedata.normalize("NFKD", username).encode("ascii", "ignore").decode("ascii")
    cleaned = re.sub(r"[^a-zA-Z0-9._+-]+", ".", normalized.lower()).strip(".")
    return cleaned or "zabbix-user"


def format_epoch_local(clock: int) -> Tuple[str, str]:
    """Retorna (humano 'YYYY-MM-DD HH:MM:SS -03:00', iso8601 'YYYY-MM-DDTHH:MM:SS-03:00')."""
    dt = datetime.fromtimestamp(clock).astimezone()
    offset = dt.strftime("%z")
    offset_colon = f"{offset[:3]}:{offset[3:]}" if len(offset) == 5 else offset
    human = f"{dt.strftime('%Y-%m-%d %H:%M:%S')} {offset_colon}".strip()
    iso = f"{dt.strftime('%Y-%m-%dT%H:%M:%S')}{offset_colon}"
    return human, iso


def pick_group_folder(groups: List[Dict[str, Any]]) -> Tuple[str, str]:
    """Escolhe a pasta de cascata (slug) e o nome legível do grupo primário."""
    names = sorted({g.get("name", "").strip() for g in groups if g.get("name")})
    if not names:
        return "custom", "Custom"

    specific = [n for n in names if n != "Templates"]
    chosen = specific[0] if specific else names[0]

    display = chosen
    folder_raw = chosen
    if folder_raw.startswith("Templates/"):
        folder_raw = folder_raw[len("Templates/"):]
    elif folder_raw == "Templates":
        folder_raw = "general"

    parts = [slugify(p) for p in folder_raw.split("/") if p.strip()]
    folder_slug = "/".join(parts) if parts else "custom"
    return folder_slug, display


class ZabbixClient:
    def __init__(self, url: str, token: str, verify_ssl: bool = True, timeout: int = 30) -> None:
        self.url = url.rstrip("/")
        self.token = token
        self.timeout = timeout
        self._ctx: Optional[ssl.SSLContext] = None
        if not verify_ssl and self.url.lower().startswith("https://"):
            self._ctx = ssl._create_unverified_context()

    def call(self, method: str, params: Any, authenticated: bool = True) -> Any:
        payload = {
            "jsonrpc": "2.0",
            "method": method,
            "params": params,
            "id": 1,
        }
        headers = {"Content-Type": "application/json-rpc"}
        if authenticated:
            headers["Authorization"] = f"Bearer {self.token}"

        data = json.dumps(payload).encode("utf-8")
        req = urllib.request.Request(self.url, data=data, headers=headers, method="POST")
        try:
            with urllib.request.urlopen(req, timeout=self.timeout, context=self._ctx) as resp:
                body = resp.read().decode("utf-8")
        except urllib.error.HTTPError as exc:
            err_body = exc.read().decode("utf-8", errors="ignore")
            raise RuntimeError(f"HTTP {exc.code} em {method}: {err_body[:300]}") from exc
        except urllib.error.URLError as exc:
            raise RuntimeError(f"Falha de rede em {method} ({self.url}): {exc}") from exc

        parsed = json.loads(body)
        if "error" in parsed:
            err = parsed["error"]
            raise RuntimeError(f"Erro API Zabbix em {method}: {err.get('message')} — {err.get('data')}")
        return parsed.get("result")


def normalize_yaml(raw_yaml: str) -> str:
    cleaned = raw_yaml.replace("\r\n", "\n")
    cleaned = VOLATILE_DATE_RE.sub("", cleaned, count=1)
    if not cleaned.endswith("\n"):
        cleaned += "\n"
    return cleaned


def extract_templateid_from_details(raw_details: Any, known_templateids: Set[str]) -> Optional[str]:
    """Tenta extrair o templateid a partir do campo JSON `details` do Audit Log."""
    if not raw_details:
        return None
    try:
        parsed = json.loads(raw_details) if isinstance(raw_details, str) else raw_details
    except Exception:
        return None
    if not isinstance(parsed, dict):
        return None

    for key, val in parsed.items():
        if not (key.endswith(".hostid") or key.endswith(".templateid") or key in ("hostid", "templateid")):
            continue
        candidates: List[str] = []
        if isinstance(val, list):
            candidates = [str(v) for v in val[1:] if v is not None]
        elif val is not None:
            candidates = [str(val)]
        for cand in candidates:
            if cand in known_templateids:
                return cand
    return None


def resolve_user_profiles(client: ZabbixClient, userids: Set[str]) -> Dict[str, Dict[str, str]]:
    """Consulta opcional a user.get para obter Nome + Sobrenome dos usuários do Audit Log."""
    profiles: Dict[str, Dict[str, str]] = {}
    clean_ids = sorted(uid for uid in userids if uid and uid != "0")
    if not clean_ids:
        return profiles
    try:
        users = client.call(
            "user.get",
            {
                "output": ["userid", "username", "name", "surname"],
                "userids": clean_ids,
            },
        )
        for u in users or []:
            uid = str(u.get("userid", ""))
            uname = str(u.get("username", "")).strip()
            full = f"{u.get('name', '')} {u.get('surname', '')}".strip()
            profiles[uid] = {
                "username": uname,
                "full_name": full,
            }
    except Exception:
        pass
    return profiles


def resolve_parent_templates(
    client: ZabbixClient,
    rows: List[Dict[str, Any]],
    known_templateids: Set[str],
) -> Dict[Tuple[int, str], str]:
    """Para itens/triggers/graphs atualizados cujo `details` não traz hostid, consulta o objeto pai."""
    resolved: Dict[Tuple[int, str], str] = {}
    item_ids: Set[str] = set()
    trigger_ids: Set[str] = set()
    graph_ids: Set[str] = set()

    for r in rows:
        rtype = int(r.get("resourcetype", -1))
        rid = str(r.get("resourceid", ""))
        action = str(r.get("action", ""))
        if not rid or action == "2":
            continue
        if rtype in (15, 36):
            item_ids.add(rid)
        elif rtype in (13, 37):
            trigger_ids.add(rid)
        elif rtype in (6, 35):
            graph_ids.add(rid)

    if item_ids:
        for method in ("item.get", "discoveryrule.get", "itemprototype.get"):
            try:
                objs = client.call(method, {"output": ["itemid", "hostid"], "itemids": sorted(item_ids)})
                for o in objs or []:
                    hid = str(o.get("hostid", ""))
                    if hid in known_templateids:
                        for rt in (15, 36):
                            resolved[(rt, str(o["itemid"]))] = hid
            except Exception:
                pass

    if trigger_ids:
        for method in ("trigger.get", "triggerprototype.get"):
            try:
                objs = client.call(
                    method,
                    {"output": ["triggerid"], "triggerids": sorted(trigger_ids), "selectHosts": ["hostid"]},
                )
                for o in objs or []:
                    for h in o.get("hosts") or []:
                        hid = str(h.get("hostid", ""))
                        if hid in known_templateids:
                            for rt in (13, 37):
                                resolved[(rt, str(o["triggerid"]))] = hid
                            break
            except Exception:
                pass

    if graph_ids:
        for method in ("graph.get", "graphprototype.get"):
            try:
                objs = client.call(
                    method,
                    {"output": ["graphid"], "graphids": sorted(graph_ids), "selectHosts": ["hostid"]},
                )
                for o in objs or []:
                    for h in o.get("hosts") or []:
                        hid = str(h.get("hostid", ""))
                        if hid in known_templateids:
                            for rt in (6, 35):
                                resolved[(rt, str(o["graphid"]))] = hid
                            break
            except Exception:
                pass

    return resolved


def fetch_template_audit_report(
    client: ZabbixClient,
    template_names_by_id: Dict[str, str],
    changed_templateids: Set[str],
    author_domain: str = "zabbix.local",
    since_epoch: Optional[int] = None,
    limit: int = 50,
) -> Dict[str, Any]:
    """Coleta eventos de auditoria ligados a templates (incluindo itens/triggers/graphs filhos)."""
    known_tids = set(template_names_by_id.keys())
    params: Dict[str, Any] = {
        "output": [
            "auditid",
            "userid",
            "username",
            "clock",
            "ip",
            "action",
            "resourcetype",
            "resourceid",
            "resourcename",
            "details",
        ],
        "filter": {
            "resourcetype": list(TEMPLATE_AUDIT_RESOURCE_TYPES.keys()),
            "action": [0, 1, 2],
        },
        "sortfield": "clock",
        "sortorder": "DESC",
        "limit": limit,
    }
    if since_epoch is not None and since_epoch > 0:
        params["time_from"] = int(since_epoch)

    try:
        rows = client.call("auditlog.get", params) or []
    except Exception as exc:
        return {"error": str(exc), "primary_author": None, "events": []}

    # Primeiro passo: tentar mapear templateid via resourceid/details
    unresolved_rows: List[Dict[str, Any]] = []
    prelim_tid: Dict[str, Optional[str]] = {}
    for r in rows:
        aid = str(r.get("auditid", ""))
        rtype = int(r.get("resourcetype", -1))
        rid = str(r.get("resourceid", ""))
        tid: Optional[str] = None
        if rtype == 30 and rid in known_tids:
            tid = rid
        else:
            tid = extract_templateid_from_details(r.get("details"), known_tids)
        prelim_tid[aid] = tid
        if tid is None and rtype in (6, 13, 15, 35, 36, 37):
            unresolved_rows.append(r)

    parent_map = resolve_parent_templates(client, unresolved_rows, known_tids) if unresolved_rows else {}
    user_profiles = resolve_user_profiles(client, {str(r.get("userid", "")) for r in rows})

    all_events: List[Dict[str, Any]] = []
    for r in rows:
        aid = str(r.get("auditid", ""))
        rtype = int(r.get("resourcetype", -1))
        rid = str(r.get("resourceid", ""))
        tid = prelim_tid.get(aid) or parent_map.get((rtype, rid))

        # Ignora itens/triggers/graphs que claramente pertencem a Hosts comuns (não templates)
        if rtype != 30 and tid is None:
            # Se details tinha um hostid explícito fora de known_tids, é um Host comum -> descarta
            raw_det = r.get("details") or ""
            if ".hostid" in str(raw_det):
                continue

        clock = int(r.get("clock", 0))
        ts_human, ts_iso = format_epoch_local(clock) if clock > 0 else ("", "")
        uid = str(r.get("userid", ""))
        uname = str(r.get("username", "") or "unknown").strip()
        prof = user_profiles.get(uid, {})
        full_name = prof.get("full_name", "").strip()
        if full_name and full_name.lower() != uname.lower():
            git_author_name = f"{full_name} ({uname})"
        else:
            git_author_name = uname

        email = f"{sanitize_email_local(uname)}@{author_domain}"
        all_events.append(
            {
                "auditid": aid,
                "clock": clock,
                "timestamp_human": ts_human,
                "timestamp_iso": ts_iso,
                "userid": uid,
                "username": uname,
                "full_name": full_name or uname,
                "git_author_name": git_author_name,
                "git_author_email": email,
                "ip": str(r.get("ip", "") or "-"),
                "action": AUDIT_ACTION_MAP.get(str(r.get("action")), str(r.get("action"))),
                "resource_type": TEMPLATE_AUDIT_RESOURCE_TYPES.get(rtype, f"Type({rtype})"),
                "resource_id": rid,
                "resource_name": str(r.get("resourcename", "")),
                "template_id": tid or "",
                "template_name": template_names_by_id.get(tid, "") if tid else "",
            }
        )

    # Prioriza eventos diretamente correlacionados aos templates alterados nesta execução
    if changed_templateids:
        matched = [e for e in all_events if e["template_id"] in changed_templateids]
        selected = matched if matched else all_events[:15]
    else:
        selected = all_events[:15]

    primary_author: Optional[Dict[str, str]] = None
    if selected:
        top = selected[0]
        primary_author = {
            "username": top["username"],
            "full_name": top["full_name"],
            "git_author_name": top["git_author_name"],
            "git_author_email": top["git_author_email"],
            "git_author_date": top["timestamp_iso"],
            "timestamp_human": top["timestamp_human"],
            "ip": top["ip"],
            "action": top["action"],
            "resource_type": top["resource_type"],
            "resource_name": top["resource_name"],
            "template_name": top["template_name"],
        }

    return {
        "primary_author": primary_author,
        "events": selected[:15],
    }


def build_templates_readme(
    zbx_version: str,
    group_counts: Dict[str, Tuple[str, int]],
    total_templates: int,
) -> str:
    lines = [
        "# Templates do Zabbix 8.0 (`zabbix8/templates`)",
        "",
        f"Catálogo versionado em cascata exportado diretamente da instância **Zabbix {zbx_version}**.",
        "",
        "- **Formato:** YAML nativo do Zabbix 8.0 (`configuration.export`), sem a linha volátil `date:` para manter `git diff` limpo.",
        f"- **Total de templates sincronizados:** **{total_templates}**.",
        "- **Índice programático:** [`catalog.json`](./catalog.json).",
        "",
        "## Estrutura em Cascata por Grupo",
        "",
        "| Pasta (`templates/...`) | Grupo no Zabbix | Quantidade |",
        "| :--- | :--- | ---: |",
    ]
    for folder in sorted(group_counts.keys()):
        display_name, count = group_counts[folder]
        lines.append(f"| [`{folder}/`](./{folder}/) | `{display_name}` | {count} |")
    lines.append("| [`custom/`](./custom/) | Templates customizados da equipe | 0 (reservado) |")

    lines.extend(
        [
            "",
            "## Como atualizar a partir do Zabbix Master",
            "",
            "```bash",
            'export ZABBIX_MASTER_URL="http://127.0.0.1:8080/api_jsonrpc.php"',
            'export ZABBIX_MASTER_TOKEN="seu_token_api"',
            "python3 scripts/export_from_master.py --clean --show-audit",
            "git status",
            "```",
            "",
            "## Como validar (Dry-Run) e aplicar em outras instâncias",
            "",
            "```bash",
            "# Dry-run (configuration.importcompare) sem alterar o destino",
            "python3 scripts/deploy_to_instances.py --instances instances.yaml --dry-run --files templates/operating-systems/linux-by-zabbix-agent.yaml",
            "",
            "# Aplicar alteração (configuration.import com deleteMissing=false)",
            "python3 scripts/deploy_to_instances.py --instances instances.yaml --apply --files templates/operating-systems/linux-by-zabbix-agent.yaml",
            "```",
            "",
        ]
    )
    return "\n".join(lines)


def main() -> int:
    parser = argparse.ArgumentParser(description="Exporta templates do Zabbix 8.0 Master em cascata YAML.")
    parser.add_argument("--url", default=None, help="URL da API JSON-RPC (padrão: env ZABBIX_MASTER_URL)")
    parser.add_argument("--token", default=None, help="Token API Zabbix (padrão: env ZABBIX_MASTER_TOKEN)")
    parser.add_argument("--env-file", default=None, help="Arquivo .env opcional para carregar URL/TOKEN")
    parser.add_argument("--output-dir", default="templates", help="Diretório raiz de saída (padrão: templates)")
    parser.add_argument("--workers", type=int, default=8, help="Threads concorrentes de exportação (padrão: 8)")
    parser.add_argument("--insecure", action="store_true", help="Desabilita verificação de certificado TLS")
    parser.add_argument("--clean", action="store_true", help="Remove arquivos .yaml obsoletos que não existem mais no Master")
    parser.add_argument("--show-audit", action="store_true", help="Exibe alterações recentes de templates no Audit Log")
    parser.add_argument("--audit-since", type=int, default=None, help="Unix epoch inicial para filtrar o Audit Log")
    parser.add_argument("--audit-json", default=None, help="Grava relatório estruturado de auditoria em arquivo JSON")
    parser.add_argument(
        "--author-domain",
        default=None,
        help="Domínio do e-mail sintético do autor Git (padrão: env ZABBIX_AUTHOR_DOMAIN ou zabbix.local)",
    )
    args = parser.parse_args()

    env_vals: Dict[str, str] = {}
    if args.env_file:
        env_vals = load_env_file(Path(args.env_file))

    url = (
        args.url
        or os.environ.get("ZABBIX_MASTER_URL")
        or env_vals.get("ZABBIX_MASTER_URL")
        or "http://127.0.0.1:8080/api_jsonrpc.php"
    )
    token = (
        args.token
        or os.environ.get("ZABBIX_MASTER_TOKEN")
        or os.environ.get("ZABBIX_API_TOKEN")
        or env_vals.get("ZABBIX_MASTER_TOKEN")
        or env_vals.get("ZABBIX_API_TOKEN")
    )
    author_domain = (
        args.author_domain
        or os.environ.get("ZABBIX_AUTHOR_DOMAIN")
        or env_vals.get("ZABBIX_AUTHOR_DOMAIN")
        or "zabbix.local"
    )
    if not token:
        print("ERRO: Defina ZABBIX_MASTER_TOKEN (ou passe --token / --env-file).", file=sys.stderr)
        return 2

    client = ZabbixClient(url=url, token=token, verify_ssl=not args.insecure)
    zbx_version = str(client.call("apiinfo.version", [], authenticated=False))
    print(f"[Zabbix GitOps] Conectado ao Master ({url}) — Zabbix {zbx_version}")

    templates = client.call(
        "template.get",
        {
            "output": ["templateid", "host", "name", "uuid"],
            "selectTemplateGroups": ["groupid", "name"],
        },
    )
    if not isinstance(templates, list):
        print("ERRO: Resposta inesperada de template.get.", file=sys.stderr)
        return 1

    templates.sort(key=lambda t: (t.get("name") or t.get("host") or "", int(t["templateid"])))
    template_names_by_id = {str(t["templateid"]): str(t.get("name") or t.get("host") or "") for t in templates}
    print(f"[Zabbix GitOps] Encontrados {len(templates)} templates. Exportando com {args.workers} workers...")

    out_root = Path(args.output_dir).resolve()
    out_root.mkdir(parents=True, exist_ok=True)
    custom_dir = out_root / "custom"
    custom_dir.mkdir(parents=True, exist_ok=True)
    gitkeep = custom_dir / ".gitkeep"
    if not gitkeep.exists():
        gitkeep.write_text("", encoding="utf-8")

    used_paths: Dict[str, int] = defaultdict(int)
    plan: List[Tuple[Dict[str, Any], str, str, Path, str]] = []
    for tpl in templates:
        folder_slug, group_display = pick_group_folder(tpl.get("templategroups", []))
        base_name = slugify(tpl.get("name") or tpl.get("host") or f"template-{tpl['templateid']}")
        rel_key = f"{folder_slug}/{base_name}"
        used_paths[rel_key] += 1
        if used_paths[rel_key] > 1:
            filename = f"{base_name}-{tpl['templateid']}.yaml"
        else:
            filename = f"{base_name}.yaml"
        rel_path = f"{folder_slug}/{filename}"
        full_path = out_root / rel_path
        plan.append((tpl, folder_slug, group_display, full_path, rel_path))

    def export_one(item: Tuple[Dict[str, Any], str, str, Path, str]) -> Dict[str, Any]:
        tpl, folder_slug, group_display, full_path, rel_path = item
        raw_yaml = client.call(
            "configuration.export",
            {
                "format": "yaml",
                "options": {"templates": [str(tpl["templateid"])]},
            },
        )
        if not isinstance(raw_yaml, str) or not raw_yaml.strip():
            raise RuntimeError(f"Export vazio para template {tpl['templateid']} ({tpl.get('name')})")

        normalized = normalize_yaml(raw_yaml)
        full_path.parent.mkdir(parents=True, exist_ok=True)
        existing = full_path.read_text(encoding="utf-8") if full_path.exists() else None
        changed = existing != normalized
        if changed:
            full_path.write_text(normalized, encoding="utf-8")

        digest = hashlib.sha256(normalized.encode("utf-8")).hexdigest()
        return {
            "templateid": str(tpl["templateid"]),
            "uuid": str(tpl.get("uuid", "")),
            "name": str(tpl.get("name", "")),
            "host": str(tpl.get("host", "")),
            "primary_group": group_display,
            "folder": folder_slug,
            "groups": sorted(g.get("name", "") for g in tpl.get("templategroups", []) if g.get("name")),
            "path": f"templates/{rel_path}",
            "sha256": digest,
            "_changed": changed,
        }

    catalog_entries: List[Dict[str, Any]] = []
    changed_templateids: Set[str] = set()
    written_count = 0
    errors: List[str] = []

    with concurrent.futures.ThreadPoolExecutor(max_workers=max(1, args.workers)) as pool:
        future_map = {pool.submit(export_one, item): item for item in plan}
        for fut in concurrent.futures.as_completed(future_map):
            try:
                entry = fut.result()
                if entry.pop("_changed"):
                    written_count += 1
                    changed_templateids.add(entry["templateid"])
                catalog_entries.append(entry)
            except Exception as exc:
                tpl_name = future_map[fut][0].get("name", "?")
                errors.append(f"{tpl_name}: {exc}")

    if errors:
        print(f"ERRO: {len(errors)} falhas durante exportação:", file=sys.stderr)
        for err in errors[:10]:
            print(f"  - {err}", file=sys.stderr)
        return 1

    catalog_entries.sort(key=lambda e: e["path"])

    removed_count = 0
    if args.clean:
        expected_abs = {(out_root.parent / e["path"]).resolve() for e in catalog_entries}
        for existing_yaml in out_root.rglob("*.yaml"):
            if existing_yaml.resolve() not in expected_abs:
                existing_yaml.unlink()
                removed_count += 1

    group_counts: Dict[str, Tuple[str, int]] = {}
    for entry in catalog_entries:
        folder = entry["folder"]
        prev_display, prev_cnt = group_counts.get(folder, (entry["primary_group"], 0))
        group_counts[folder] = (prev_display, prev_cnt + 1)

    catalog_payload = {
        "zabbix_version": zbx_version,
        "total_templates": len(catalog_entries),
        "groups": {k: group_counts[k][1] for k in sorted(group_counts.keys())},
        "templates": catalog_entries,
    }
    catalog_file = out_root / "catalog.json"
    catalog_file.write_text(
        json.dumps(catalog_payload, indent=2, ensure_ascii=False) + "\n",
        encoding="utf-8",
    )

    readme_file = out_root / "README.md"
    readme_file.write_text(
        build_templates_readme(zbx_version, group_counts, len(catalog_entries)),
        encoding="utf-8",
    )

    print(
        f"[Zabbix GitOps] Concluído: {len(catalog_entries)} templates catalogados "
        f"({written_count} criados/atualizados, {removed_count} removidos)."
    )

    if args.show_audit or args.audit_json:
        since = args.audit_since if args.audit_since is not None else int(time.time()) - 86400
        audit_report = fetch_template_audit_report(
            client=client,
            template_names_by_id=template_names_by_id,
            changed_templateids=changed_templateids,
            author_domain=author_domain,
            since_epoch=since,
        )
        if args.audit_json:
            audit_path = Path(args.audit_json)
            audit_path.parent.mkdir(parents=True, exist_ok=True)
            audit_path.write_text(
                json.dumps(audit_report, indent=2, ensure_ascii=False) + "\n",
                encoding="utf-8",
            )
        if args.show_audit:
            events = audit_report.get("events") or []
            if events:
                print("[Zabbix GitOps] Auditoria de templates (Audit Log):")
                for ev in events:
                    tpl_part = f" -> Template: {ev['template_name']}" if ev["template_name"] else ""
                    print(
                        f"  - {ev['timestamp_human']} | Usuário: {ev['git_author_name']} | "
                        f"IP: {ev['ip']} | {ev['action']} [{ev['resource_type']}] "
                        f"\"{ev['resource_name']}\"{tpl_part}"
                    )
            else:
                print("[Zabbix GitOps] Nenhum evento de alteração de template encontrado na janela do Audit Log.")

    return 0


if __name__ == "__main__":
    sys.exit(main())
