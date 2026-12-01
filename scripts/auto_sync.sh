#!/usr/bin/env bash
# ============================================================
# auto_sync.sh — Sincronização automática Zabbix 8.0 Master -> Git
# ============================================================
# Cenário 1 (Script + CRON):
#   1. Garante execução exclusiva via flock (sem sobreposição).
#   2. Exporta templates do Zabbix Master (sem timestamp volátil).
#   3. Se não houver mudança real em templates/, encerra sem commit.
#   4. Se houver mudança, consulta Audit Log, gera commit detalhado
#      e faz push automático para a branch configurada (padrão: main).
#
# Variáveis opcionais (via ambiente ou arquivo .env):
#   ZABBIX_MASTER_URL    (padrão: http://127.0.0.1:8080/api_jsonrpc.php)
#   ZABBIX_MASTER_TOKEN  ou ZABBIX_API_TOKEN
#   ZABBIX_ENV_FILE      (caminho explícito para o .env)
#   SYNC_BRANCH          (padrão: main; use sync/zabbix-master para fluxo via PR)
#   SYNC_CLEAN           (padrão: true -> remove YAMLs de templates excluídos)
#   SYNC_PUSH            (padrão: true -> false para testar sem git push)
# ============================================================

set -euo pipefail

export PATH="/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin:${PATH:-}"

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
REPO_DIR="$(cd "${SCRIPT_DIR}/.." && pwd)"
LOG_DIR="${REPO_DIR}/logs"
LOG_FILE="${LOG_DIR}/auto_sync.log"
LOCK_FILE="${LOG_DIR}/.auto_sync.lock"

ENV_FILE="${ZABBIX_ENV_FILE:-}"
SYNC_BRANCH="${SYNC_BRANCH:-main}"
SYNC_CLEAN="${SYNC_CLEAN:-true}"
SYNC_PUSH="${SYNC_PUSH:-true}"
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
            sed -n '2,23p' "$0"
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

# Carrega ZABBIX_MASTER_URL / SYNC_BRANCH do .env se presentes (sem expor tokens em log)
if [[ -n "${ENV_FILE}" && -f "${ENV_FILE}" ]]; then
    env_url="$(grep -E '^ZABBIX_MASTER_URL=' "${ENV_FILE}" | tail -n1 | cut -d= -f2- | tr -d "\"'\r" || true)"
    if [[ -n "${env_url}" ]]; then
        ZABBIX_MASTER_URL="${env_url}"
    fi
    env_branch="$(grep -E '^SYNC_BRANCH=' "${ENV_FILE}" | tail -n1 | cut -d= -f2- | tr -d "\"'\r" || true)"
    if [[ -n "${env_branch}" ]]; then
        SYNC_BRANCH="${env_branch}"
    fi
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

# Executa exportação do Zabbix Master
EXPORT_ARGS=(
    "scripts/export_from_master.py"
    "--url" "${ZABBIX_MASTER_URL}"
    "--show-audit"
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
AUDIT_LINES="$(printf '%s\n' "${EXPORT_OUTPUT}" | grep -E '^  - \[' | head -n 10 || true)"

log "Alterações detectadas em templates/ (${CHANGED_YAML_COUNT} arquivo(s) .yaml)."

if [[ "${DRY_RUN}" == "true" ]]; then
    log "[DRY-RUN] Commit e push ignorados. Arquivos alterados:"
    printf '%s\n' "${CHANGED_LIST}" | tee -a "${LOG_FILE}"
    exit 0
fi

# Commit somente dos arquivos em templates/
git add -A -- templates/

COMMIT_TITLE="chore(templates): sincronizar ${CHANGED_YAML_COUNT} template(s) do Zabbix 8.0 Master"
COMMIT_BODY="Sincronização automática executada por scripts/auto_sync.sh.

Arquivos alterados em templates/:
${CHANGED_LIST}"

if [[ -n "${AUDIT_LINES}" ]]; then
    COMMIT_BODY="${COMMIT_BODY}

Últimas alterações registradas no Audit Log do Zabbix:
${AUDIT_LINES}"
fi

git commit -m "${COMMIT_TITLE}" -m "${COMMIT_BODY}" >> "${LOG_FILE}" 2>&1
NEW_SHA="$(git rev-parse --short HEAD)"
log "Commit criado: ${NEW_SHA} (${COMMIT_TITLE})"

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
