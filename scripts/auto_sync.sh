#!/usr/bin/env bash
# ============================================================
# auto_sync.sh — Sincronização automática Zabbix 8.0 Master -> Git
# ============================================================
# Cenário 1 (Script + CRON):
#   1. Garante execução exclusiva via flock (sem sobreposição).
#   2. Exporta templates do Zabbix Master (sem timestamp volátil).
#   3. Se não houver mudança real em templates/, encerra sem commit.
#   4. Se houver mudança, consulta o Audit Log completo do Zabbix
#      (usuário, nome completo, data/hora exata, IP, ação e objeto),
#      atribui o Author do commit ao usuário do Zabbix (não precisa
#      ter conta no Git!) e faz push automático para a branch.
#
# Variáveis opcionais (via ambiente ou arquivo .env):
#   ZABBIX_MASTER_URL       (padrão: http://127.0.0.1:8080/api_jsonrpc.php)
#   ZABBIX_MASTER_TOKEN     ou ZABBIX_API_TOKEN
#   ZABBIX_ENV_FILE         (caminho explícito para o .env)
#   ZABBIX_AUTHOR_DOMAIN    (padrão: zabbix.local -> usuario@zabbix.local)
#   SYNC_USE_ZABBIX_AUTHOR  (padrão: true -> usa usuário do Zabbix como Git Author)
#   SYNC_BRANCH             (padrão: main; use sync/zabbix-master para fluxo via PR)
#   SYNC_CLEAN              (padrão: true -> remove YAMLs de templates excluídos)
#   SYNC_PUSH               (padrão: true -> false para testar sem git push)
# ============================================================

set -euo pipefail

export PATH="/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin:${PATH:-}"

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
REPO_DIR="$(cd "${SCRIPT_DIR}/.." && pwd)"
LOG_DIR="${REPO_DIR}/logs"
LOG_FILE="${LOG_DIR}/auto_sync.log"
LOCK_FILE="${LOG_DIR}/.auto_sync.lock"
AUDIT_JSON="${LOG_DIR}/.last_audit.json"

ENV_FILE="${ZABBIX_ENV_FILE:-}"
SYNC_BRANCH="${SYNC_BRANCH:-main}"
SYNC_CLEAN="${SYNC_CLEAN:-true}"
SYNC_PUSH="${SYNC_PUSH:-true}"
SYNC_USE_ZABBIX_AUTHOR="${SYNC_USE_ZABBIX_AUTHOR:-true}"
ZABBIX_AUTHOR_DOMAIN="${ZABBIX_AUTHOR_DOMAIN:-zabbix.local}"
ZABBIX_MASTER_URL="${ZABBIX_MASTER_URL:-http://127.0.0.1:8080/api_jsonrpc.php}"
DRY_RUN="false"

while [[ $# -gt 0 ]]; do
    case "$1" in
        --env-file)
            ENV_FILE="$2"
            shift 2
            ;;
        --branch)
            SYNC_BRANCH="$2"
            shift 2
            ;;
        --url)
            ZABBIX_MASTER_URL="$2"
            shift 2
            ;;
        --author-domain)
            ZABBIX_AUTHOR_DOMAIN="$2"
            shift 2
            ;;
        --no-push)
            SYNC_PUSH="false"
            shift
            ;;
        --dry-run)
            DRY_RUN="true"
            SYNC_PUSH="false"
            shift
            ;;
        -h|--help)
            sed -n '2,25p' "$0"
            exit 0
            ;;
        *)
            echo "Argumento desconhecido: $1" >&2
            exit 2
            ;;
    esac
done

mkdir -p "${LOG_DIR}"

# Rotação simples: se log passar de 5 MB, mantém últimas 1000 linhas
if [[ -f "${LOG_FILE}" ]] && [[ "$(wc -c < "${LOG_FILE}")" -gt 5242880 ]]; then
    tail -n 1000 "${LOG_FILE}" > "${LOG_FILE}.tmp" && mv "${LOG_FILE}.tmp" "${LOG_FILE}"
fi

log() {
    local ts
    ts="$(date '+%Y-%m-%d %H:%M:%S')"
    echo "[${ts}] [auto_sync] $*" | tee -a "${LOG_FILE}"
}

# Lock exclusivo para evitar duas execuções simultâneas via cron
exec 9>"${LOCK_FILE}"
if ! flock -n 9; then
    log "Outra instância já está em execução. Encerrando."
    exit 0
fi

# Descobre arquivo .env caso não tenha sido informado explicitamente
if [[ -z "${ENV_FILE}" ]]; then
    if [[ -f "${REPO_DIR}/.env" ]]; then
        ENV_FILE="${REPO_DIR}/.env"
    elif [[ -f "${REPO_DIR}/../.env" ]]; then
        ENV_FILE="${REPO_DIR}/../.env"
    fi
fi

# Carrega opções não-sensíveis do .env se presentes (sem expor tokens em log)
if [[ -n "${ENV_FILE}" && -f "${ENV_FILE}" ]]; then
    for var_name in ZABBIX_MASTER_URL SYNC_BRANCH ZABBIX_AUTHOR_DOMAIN SYNC_USE_ZABBIX_AUTHOR; do
        env_val="$(grep -E "^${var_name}=" "${ENV_FILE}" | tail -n1 | cut -d= -f2- | tr -d "\"'\r" || true)"
        if [[ -n "${env_val}" ]]; then
            printf -v "${var_name}" '%s' "${env_val}"
        fi
    done
fi

cd "${REPO_DIR}"

# Garante branch de trabalho coerente
CURRENT_BRANCH="$(git rev-parse --abbrev-ref HEAD)"
if [[ "${CURRENT_BRANCH}" != "${SYNC_BRANCH}" ]]; then
    if git show-ref --verify --quiet "refs/heads/${SYNC_BRANCH}"; then
        git checkout "${SYNC_BRANCH}" >> "${LOG_FILE}" 2>&1
    else
        git checkout -b "${SYNC_BRANCH}" >> "${LOG_FILE}" 2>&1
    fi
fi

# Atualiza referência remota com segurança se o working tree estiver limpo
if [[ -z "$(git status --porcelain)" ]]; then
    git fetch origin "${SYNC_BRANCH}" >> "${LOG_FILE}" 2>&1 || true
    if git show-ref --verify --quiet "refs/remotes/origin/${SYNC_BRANCH}"; then
        git merge --ff-only "origin/${SYNC_BRANCH}" >> "${LOG_FILE}" 2>&1 || \
            log "AVISO: não foi possível fast-forward com origin/${SYNC_BRANCH}; prosseguindo no estado local."
    fi
fi

# Janela de auditoria: desde o último commit em templates/ (com folga de 120s)
LAST_TPL_COMMIT_EPOCH="$(git log -1 --format=%ct -- templates/ 2>/dev/null || echo 0)"
if [[ "${LAST_TPL_COMMIT_EPOCH}" =~ ^[0-9]+$ ]] && [[ "${LAST_TPL_COMMIT_EPOCH}" -gt 120 ]]; then
    AUDIT_SINCE="$((LAST_TPL_COMMIT_EPOCH - 120))"
else
    AUDIT_SINCE="$(( $(date +%s) - 3600 ))"
fi

rm -f "${AUDIT_JSON}"

# Executa exportação do Zabbix Master + coleta de auditoria estruturada
EXPORT_ARGS=(
    "scripts/export_from_master.py"
    "--url" "${ZABBIX_MASTER_URL}"
    "--show-audit"
    "--audit-since" "${AUDIT_SINCE}"
    "--audit-json" "${AUDIT_JSON}"
    "--author-domain" "${ZABBIX_AUTHOR_DOMAIN}"
)
if [[ -n "${ENV_FILE}" && -f "${ENV_FILE}" ]]; then
    EXPORT_ARGS+=("--env-file" "${ENV_FILE}")
fi
if [[ "${SYNC_CLEAN}" == "true" ]]; then
    EXPORT_ARGS+=("--clean")
fi

EXPORT_OUTPUT="$(python3 "${EXPORT_ARGS[@]}" 2>&1)" || {
    log "ERRO ao exportar templates do Zabbix Master:"
    printf '%s\n' "${EXPORT_OUTPUT}" | tee -a "${LOG_FILE}"
    exit 1
}

# Verifica se houve alteração real em templates/
CHANGED_STATUS="$(git status --porcelain -- templates/)"
if [[ -z "${CHANGED_STATUS}" ]]; then
    log "Sem alterações nos templates (branch=${SYNC_BRANCH})."
    exit 0
fi

CHANGED_YAML_COUNT="$(printf '%s\n' "${CHANGED_STATUS}" | grep -cE '\.yaml$' || true)"
CHANGED_LIST="$(printf '%s\n' "${CHANGED_STATUS}" | head -n 25)"

# Extrai autor principal e bloco formatado de auditoria a partir do JSON
AUDIT_META_FILE="${LOG_DIR}/.commit_meta.env"
AUDIT_BODY_FILE="${LOG_DIR}/.commit_audit.txt"
python3 - "${AUDIT_JSON}" "${AUDIT_META_FILE}" "${AUDIT_BODY_FILE}" <<'PY'
import json, pathlib, shlex, sys

src, meta_out, body_out = map(pathlib.Path, sys.argv[1:4])
data = json.loads(src.read_text(encoding="utf-8")) if src.is_file() else {}
primary = data.get("primary_author") or {}
events = data.get("events") or []

meta_lines = [
    f"ZBX_AUTHOR_NAME={shlex.quote(str(primary.get('git_author_name', '')))}",
    f"ZBX_AUTHOR_EMAIL={shlex.quote(str(primary.get('git_author_email', '')))}",
    f"ZBX_AUTHOR_DATE={shlex.quote(str(primary.get('git_author_date', '')))}",
    f"ZBX_USERNAME={shlex.quote(str(primary.get('username', '')))}",
    f"ZBX_TIMESTAMP={shlex.quote(str(primary.get('timestamp_human', '')))}",
]
meta_out.write_text("\n".join(meta_lines) + "\n", encoding="utf-8")

body_lines = []
for ev in events[:12]:
    tpl = f" -> Template: {ev['template_name']}" if ev.get("template_name") else ""
    body_lines.append(
        f"- {ev.get('timestamp_human', '')} | Usuário: {ev.get('git_author_name', 'unknown')} | "
        f"IP: {ev.get('ip', '-')} | {ev.get('action', '')} [{ev.get('resource_type', '')}] "
        f"\"{ev.get('resource_name', '')}\"{tpl}"
    )
body_out.write_text("\n".join(body_lines), encoding="utf-8")
PY

# shellcheck disable=SC1090
source "${AUDIT_META_FILE}"
AUDIT_BLOCK="$(cat "${AUDIT_BODY_FILE}" 2>/dev/null || true)"

log "Alterações detectadas em templates/ (${CHANGED_YAML_COUNT} arquivo(s) .yaml | Autor Zabbix: ${ZBX_USERNAME:-desconhecido})."

if [[ "${DRY_RUN}" == "true" ]]; then
    log "[DRY-RUN] Commit e push ignorados. Arquivos alterados:"
    printf '%s\n' "${CHANGED_LIST}" | tee -a "${LOG_FILE}"
    if [[ -n "${AUDIT_BLOCK}" ]]; then
        log "[DRY-RUN] Auditoria capturada:"
        printf '%s\n' "${AUDIT_BLOCK}" | tee -a "${LOG_FILE}"
    fi
    exit 0
fi

# Monta título e corpo do commit com auditoria completa
if [[ -n "${ZBX_USERNAME}" && -n "${ZBX_TIMESTAMP}" ]]; then
    COMMIT_TITLE="chore(templates): sincronizar ${CHANGED_YAML_COUNT} template(s) — por ${ZBX_USERNAME} (${ZBX_TIMESTAMP})"
elif [[ -n "${ZBX_USERNAME}" ]]; then
    COMMIT_TITLE="chore(templates): sincronizar ${CHANGED_YAML_COUNT} template(s) — por ${ZBX_USERNAME}"
else
    COMMIT_TITLE="chore(templates): sincronizar ${CHANGED_YAML_COUNT} template(s) do Zabbix 8.0 Master"
fi

COMMIT_BODY="Sincronização automática executada por scripts/auto_sync.sh."
if [[ -n "${AUDIT_BLOCK}" ]]; then
    COMMIT_BODY="${COMMIT_BODY}

Auditoria Zabbix 8.0 (quem alterou, data/hora exata, IP e recurso):
${AUDIT_BLOCK}"
fi

COMMIT_BODY="${COMMIT_BODY}

Arquivos alterados em templates/:
${CHANGED_LIST}"

git add -A -- templates/

# Usa o usuário real do Zabbix como Git Author (sem exigir conta cadastrada no Git!)
# enquanto o Committer permanece a conta configurada no repositório/servidor.
if [[ "${SYNC_USE_ZABBIX_AUTHOR}" == "true" && -n "${ZBX_AUTHOR_NAME}" && -n "${ZBX_AUTHOR_EMAIL}" ]]; then
    if [[ -n "${ZBX_AUTHOR_DATE}" ]]; then
        GIT_AUTHOR_NAME="${ZBX_AUTHOR_NAME}" \
        GIT_AUTHOR_EMAIL="${ZBX_AUTHOR_EMAIL}" \
        GIT_AUTHOR_DATE="${ZBX_AUTHOR_DATE}" \
            git commit -m "${COMMIT_TITLE}" -m "${COMMIT_BODY}" >> "${LOG_FILE}" 2>&1
    else
        GIT_AUTHOR_NAME="${ZBX_AUTHOR_NAME}" \
        GIT_AUTHOR_EMAIL="${ZBX_AUTHOR_EMAIL}" \
            git commit -m "${COMMIT_TITLE}" -m "${COMMIT_BODY}" >> "${LOG_FILE}" 2>&1
    fi
else
    git commit -m "${COMMIT_TITLE}" -m "${COMMIT_BODY}" >> "${LOG_FILE}" 2>&1
fi

NEW_SHA="$(git rev-parse --short HEAD)"
log "Commit criado: ${NEW_SHA} (${COMMIT_TITLE} | Author: ${ZBX_AUTHOR_NAME:-git-default} <${ZBX_AUTHOR_EMAIL:-git-default}>)"

if [[ "${SYNC_PUSH}" == "true" ]]; then
    if git push -u origin "${SYNC_BRANCH}" >> "${LOG_FILE}" 2>&1; then
        log "Push concluído com sucesso para origin/${SYNC_BRANCH} (${NEW_SHA})."
    else
        log "ERRO ao executar git push para origin/${SYNC_BRANCH}."
        exit 1
    fi
else
    log "SYNC_PUSH=false — commit mantido apenas localmente (${NEW_SHA})."
fi
