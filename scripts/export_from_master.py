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
  - Consulta opcional ao Audit Log (resourcetype=30) para identificar o autor das edições recentes.

Uso:
  export ZABBIX_MASTER_URL="http://127.0.0.1:8080/api_jsonrpc.php"
  export ZABBIX_MASTER_TOKEN="seu_token_api"
  python3 scripts/export_from_master.py --clean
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
import unicodedata
import urllib.error
import urllib.request
from collections import defaultdict
from pathlib import Path
from typing import Any, Dict, List, Optional, Tuple


VOLATILE_DATE_RE = re.compile(r"^  date: [^\n]*\n", flags=re.MULTILINE)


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


def pick_group_folder(groups: List[Dict[str, Any]]) -> Tuple[str, str]:
    """Escolhe a pasta de cascata (slug) e o nome legível do grupo primário."""
    names = sorted({g.get("name", "").strip() for g in groups if g.get("name")})
    if not names:
        return "custom", "Custom"

    # Prioriza subgrupos de "Templates/<Subgrupo>" sobre o grupo genérico "Templates"
    specific = [n for n in names if n != "Templates"]
    chosen = specific[0] if specific else names[0]

    display = chosen
    folder_raw = chosen
    if folder_raw.startswith("Templates/"):
        folder_raw = folder_raw[len("Templates/"):]
    elif folder_raw == "Templates":
        folder_raw = "general"

    # Mantém cascata de subníveis caso o grupo tenha mais de uma barra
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


def fetch_recent_template_authors(client: ZabbixClient, limit: int = 10) -> List[Dict[str, str]]:
    """Consulta opcional ao auditlog (resourcetype=30 -> Template) para rastreabilidade."""
    try:
        rows = client.call(
            "auditlog.get",
            {
                "output": ["clock", "username", "action", "resourcename", "resourceid"],
                "filter": {"resourcetype": 30},
                "sortfield": "clock",
                "sortorder": "DESC",
                "limit": limit,
            },
        )
        action_map = {"0": "create", "1": "update", "2": "delete"}
        return [
            {
                "username": str(r.get("username", "unknown")),
                "action": action_map.get(str(r.get("action")), str(r.get("action"))),
                "template": str(r.get("resourcename", "")),
                "templateid": str(r.get("resourceid", "")),
            }
            for r in (rows or [])
        ]
    except Exception:
        return []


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
            "python3 scripts/export_from_master.py --clean",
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
    parser.add_argument("--show-audit", action="store_true", help="Exibe últimas alterações de templates no Audit Log")
    args = parser.parse_args()

    env_vals: Dict[str, str] = {}
    if args.env_file:
        env_vals = load_env_file(Path(args.env_file))

    url = args.url or os.environ.get("ZABBIX_MASTER_URL") or env_vals.get("ZABBIX_MASTER_URL") or "http://127.0.0.1:8080/api_jsonrpc.php"
    token = (
        args.token
        or os.environ.get("ZABBIX_MASTER_TOKEN")
        or os.environ.get("ZABBIX_API_TOKEN")
        or env_vals.get("ZABBIX_MASTER_TOKEN")
        or env_vals.get("ZABBIX_API_TOKEN")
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

    # Ordenação determinística por nome e templateid
    templates.sort(key=lambda t: (t.get("name") or t.get("host") or "", int(t["templateid"])))
    print(f"[Zabbix GitOps] Encontrados {len(templates)} templates. Exportando com {args.workers} workers...")

    out_root = Path(args.output_dir).resolve()
    out_root.mkdir(parents=True, exist_ok=True)
    custom_dir = out_root / "custom"
    custom_dir.mkdir(parents=True, exist_ok=True)
    gitkeep = custom_dir / ".gitkeep"
    if not gitkeep.exists():
        gitkeep.write_text("", encoding="utf-8")

    # Resolve caminhos únicos antes da exportação concorrente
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
    written_count = 0
    errors: List[str] = []

    with concurrent.futures.ThreadPoolExecutor(max_workers=max(1, args.workers)) as pool:
        future_map = {pool.submit(export_one, item): item for item in plan}
        for fut in concurrent.futures.as_completed(future_map):
            try:
                entry = fut.result()
                if entry.pop("_changed"):
                    written_count += 1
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

    # Remove arquivos obsoletos se --clean estiver ativo
    removed_count = 0
    if args.clean:
        expected_abs = {(out_root.parent / e["path"]).resolve() for e in catalog_entries}
        for existing_yaml in out_root.rglob("*.yaml"):
            if existing_yaml.resolve() not in expected_abs:
                existing_yaml.unlink()
                removed_count += 1

    # Agrupa contagem por pasta para README.md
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

    if args.show_audit:
        recent = fetch_recent_template_authors(client, limit=10)
        if recent:
            print("[Zabbix GitOps] Últimas alterações de templates (Audit Log):")
            for row in recent:
                print(f"  - [{row['action']}] {row['template']} (por: {row['username']})")

    return 0


if __name__ == "__main__":
    sys.exit(main())
