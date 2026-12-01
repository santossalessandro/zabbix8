#!/usr/bin/env python3
"""
deploy_to_instances.py — Valida (dry-run) ou aplica templates YAML em múltiplas instâncias Zabbix 8.0.

Modos:
  --dry-run   Executa `configuration.importcompare` (somente leitura, exibe diff antes de aplicar).
  --apply     Executa `configuration.import` (padrão seguro: deleteMissing=false).

Seleção de arquivos:
  --files templates/operating-systems/linux-by-zabbix-agent.yaml ...
  --changed-from-git origin/main
  --all

Seleção de destinos:
  --instances instances.yaml           (multi-instância via arquivo YAML)
  --url http://... --token-env VAR     (alvo único direto via CLI / CI)
"""

from __future__ import annotations

import argparse
import json
import os
import ssl
import subprocess
import sys
import urllib.error
import urllib.request
from pathlib import Path
from typing import Any, Dict, List, Optional


def parse_instances_yaml(path: Path) -> List[Dict[str, Any]]:
    """Lê instances.yaml usando PyYAML (se instalado) ou fallback nativo para o schema padrão."""
    raw = path.read_text(encoding="utf-8")
    try:
        import yaml  # type: ignore

        data = yaml.safe_load(raw) or {}
        return list(data.get("instances") or [])
    except ImportError:
        pass

    # Fallback parser leve (stdlib) para o formato de instances.example.yaml
    instances: List[Dict[str, Any]] = []
    current: Optional[Dict[str, Any]] = None
    for raw_line in raw.splitlines():
        line = raw_line.split("#", 1)[0].rstrip()
        stripped = line.strip()
        if not stripped or stripped == "instances:":
            continue
        if stripped.startswith("- "):
            if current:
                instances.append(current)
            current = {}
            stripped = stripped[2:].strip()
        if current is None or ":" not in stripped:
            continue
        key, val = stripped.split(":", 1)
        key = key.strip()
        val = val.strip().strip('"').strip("'")
        if val.lower() == "true":
            parsed_val: Any = True
        elif val.lower() == "false":
            parsed_val = False
        else:
            parsed_val = val
        current[key] = parsed_val
    if current:
        instances.append(current)
    return instances


def load_env_file(env_path: Path) -> Dict[str, str]:
    values: Dict[str, str] = {}
    if not env_path.is_file():
        return values
    for raw_line in env_path.read_text(encoding="utf-8", errors="ignore").splitlines():
        line = raw_line.strip()
        if not line or line.startswith("#") or "=" not in line:
            continue
        k, v = line.split("=", 1)
        values[k.strip()] = v.strip().strip('"').strip("'")
    return values


class ZabbixDeployClient:
    def __init__(self, url: str, token: str, verify_ssl: bool = True, timeout: int = 60) -> None:
        self.url = url.rstrip("/")
        self.token = token
        self.timeout = timeout
        self._ctx: Optional[ssl.SSLContext] = None
        if not verify_ssl and self.url.lower().startswith("https://"):
            self._ctx = ssl._create_unverified_context()

    def call(self, method: str, params: Any, authenticated: bool = True) -> Any:
        payload = {"jsonrpc": "2.0", "method": method, "params": params, "id": 1}
        headers = {"Content-Type": "application/json-rpc"}
        if authenticated:
            headers["Authorization"] = f"Bearer {self.token}"

        req = urllib.request.Request(
            self.url,
            data=json.dumps(payload).encode("utf-8"),
            headers=headers,
            method="POST",
        )
        try:
            with urllib.request.urlopen(req, timeout=self.timeout, context=self._ctx) as resp:
                body = resp.read().decode("utf-8")
        except urllib.error.HTTPError as exc:
            err_body = exc.read().decode("utf-8", errors="ignore")
            raise RuntimeError(f"HTTP {exc.code} em {method}: {err_body[:300]}") from exc
        except urllib.error.URLError as exc:
            raise RuntimeError(f"Erro de conexão em {self.url}: {exc}") from exc

        parsed = json.loads(body)
        if "error" in parsed:
            err = parsed["error"]
            raise RuntimeError(f"{err.get('message')} — {err.get('data')}")
        return parsed.get("result")


def build_import_rules(delete_missing: bool) -> Dict[str, Dict[str, bool]]:
    return {
        "template_groups": {"createMissing": True, "updateExisting": True},
        "templates": {"createMissing": True, "updateExisting": True},
        "valueMaps": {"createMissing": True, "updateExisting": True, "deleteMissing": delete_missing},
        "templateLinkage": {"createMissing": True, "deleteMissing": delete_missing},
        "items": {"createMissing": True, "updateExisting": True, "deleteMissing": delete_missing},
        "discoveryRules": {"createMissing": True, "updateExisting": True, "deleteMissing": delete_missing},
        "triggers": {"createMissing": True, "updateExisting": True, "deleteMissing": delete_missing},
        "graphs": {"createMissing": True, "updateExisting": True, "deleteMissing": delete_missing},
        "httptests": {"createMissing": True, "updateExisting": True, "deleteMissing": delete_missing},
        "templateDashboards": {"createMissing": True, "updateExisting": True, "deleteMissing": delete_missing},
    }


def summarize_compare(diff_result: Any) -> str:
    if not diff_result:
        return "sem diferenças"
    if isinstance(diff_result, dict):
        parts: List[str] = []
        for section, changes in diff_result.items():
            if isinstance(changes, dict):
                counts = [f"{k}={len(v)}" for k, v in changes.items() if isinstance(v, list) and v]
                if counts:
                    parts.append(f"{section}({', '.join(counts)})")
        return "; ".join(parts) if parts else "sem diferenças"
    return str(diff_result)[:160]


def discover_changed_files(base_ref: str) -> List[Path]:
    cmd = ["git", "diff", "--name-only", "--diff-filter=ACMR", f"{base_ref}...HEAD", "--", "templates/"]
    res = subprocess.run(cmd, capture_output=True, text=True, check=False)
    if res.returncode != 0:
        raise RuntimeError(f"git diff falhou ({base_ref}): {res.stderr.strip()}")
    return [Path(p) for p in res.stdout.splitlines() if p.endswith(".yaml") and Path(p).is_file()]


def main() -> int:
    parser = argparse.ArgumentParser(description="Valida ou aplica templates YAML em instâncias Zabbix 8.0.")
    mode = parser.add_mutually_exclusive_group(required=True)
    mode.add_argument("--dry-run", action="store_true", help="Apenas compara (configuration.importcompare)")
    mode.add_argument("--apply", action="store_true", help="Importa de fato (configuration.import)")

    parser.add_argument("--instances", default=None, help="Arquivo instances.yaml com lista de instâncias")
    parser.add_argument("--url", default=None, help="URL única de destino (alternativa a --instances)")
    parser.add_argument("--token-env", default="ZABBIX_MASTER_TOKEN", help="Nome da env var com token (usado com --url)")
    parser.add_argument("--env-file", default=None, help="Arquivo .env opcional para resolver tokens localmente")
    parser.add_argument("--insecure", action="store_true", help="Ignora validação SSL (usado com --url)")

    parser.add_argument("--files", nargs="*", default=[], help="Lista de arquivos .yaml de templates")
    parser.add_argument("--changed-from-git", default=None, help="Detecta templates alterados via git diff <ref>...HEAD")
    parser.add_argument("--all", action="store_true", help="Seleciona todos os arquivos .yaml em templates/")
    parser.add_argument(
        "--delete-missing",
        action="store_true",
        help="ATENÇÃO: habilita deleteMissing=true (remove itens/triggers ausentes no YAML)",
    )
    args = parser.parse_args()

    env_vals = load_env_file(Path(args.env_file)) if args.env_file else {}

    # 1. Resolve lista de arquivos YAML
    yaml_files: List[Path] = []
    if args.all:
        yaml_files = sorted(Path("templates").rglob("*.yaml"))
    elif args.changed_from_git:
        yaml_files = sorted(discover_changed_files(args.changed_from_git))
    elif args.files:
        yaml_files = [Path(f) for f in args.files if f.endswith(".yaml")]
    else:
        print("ERRO: informe --files, --changed-from-git ou --all.", file=sys.stderr)
        return 2

    yaml_files = [f for f in yaml_files if f.is_file()]
    if not yaml_files:
        print("[Zabbix Deploy] Nenhum arquivo .yaml de template selecionado. Nada a fazer.")
        return 0

    # 2. Resolve instâncias alvo
    targets: List[Dict[str, Any]] = []
    if args.instances:
        inst_path = Path(args.instances)
        if not inst_path.is_file():
            print(f"ERRO: arquivo de instâncias não encontrado: {inst_path}", file=sys.stderr)
            return 2
        for inst in parse_instances_yaml(inst_path):
            if inst.get("enabled", True):
                targets.append(inst)
    elif args.url:
        targets.append(
            {
                "name": "cli-target",
                "url": args.url,
                "token_env": args.token_env,
                "verify_ssl": not args.insecure,
                "enabled": True,
            }
        )
    else:
        print("ERRO: informe --instances <arquivo> ou --url <endpoint>.", file=sys.stderr)
        return 2

    if not targets:
        print("[Zabbix Deploy] Nenhuma instância habilitada encontrada.")
        return 0

    rules = build_import_rules(delete_missing=args.delete_missing)
    method = "configuration.importcompare" if args.dry_run else "configuration.import"
    mode_label = "DRY-RUN (importcompare)" if args.dry_run else "APPLY (import)"

    print(
        f"[Zabbix Deploy] Modo: {mode_label} | Templates: {len(yaml_files)} | "
        f"Instâncias: {len(targets)} | deleteMissing={args.delete_missing}"
    )

    failures = 0
    for target in targets:
        name = str(target.get("name", target.get("url")))
        url = str(target["url"])
        token_env = str(target.get("token_env", "ZABBIX_MASTER_TOKEN"))
        token = os.environ.get(token_env) or env_vals.get(token_env)
        if not token:
            print(f"  [ERRO] {name}: variável de ambiente '{token_env}' não definida.", file=sys.stderr)
            failures += 1
            continue

        client = ZabbixDeployClient(
            url=url,
            token=token,
            verify_ssl=bool(target.get("verify_ssl", True)),
        )
        try:
            ver = client.call("apiinfo.version", [], authenticated=False)
            print(f"\n==> Instância: {name} ({url}) [Zabbix {ver}]")
        except Exception as exc:
            print(f"  [ERRO] {name}: falha ao consultar versão da API: {exc}", file=sys.stderr)
            failures += 1
            continue

        for yml in yaml_files:
            source = yml.read_text(encoding="utf-8")
            try:
                result = client.call(
                    method,
                    {
                        "format": "yaml",
                        "rules": rules,
                        "source": source,
                    },
                )
                if args.dry_run:
                    summary = summarize_compare(result)
                    print(f"  [OK] {yml.as_posix()} -> {summary}")
                else:
                    print(f"  [APLICADO] {yml.as_posix()} -> result={result}")
            except Exception as exc:
                print(f"  [FALHA] {yml.as_posix()} -> {exc}", file=sys.stderr)
                failures += 1

    if failures:
        print(f"\n[Zabbix Deploy] Finalizado com {failures} falha(s).", file=sys.stderr)
        return 1

    print("\n[Zabbix Deploy] Finalizado com sucesso (0 falhas).")
    return 0


if __name__ == "__main__":
    sys.exit(main())
