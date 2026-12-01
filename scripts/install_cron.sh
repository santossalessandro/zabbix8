#!/usr/bin/env bash
# ============================================================
# install_cron.sh — Instala, consulta ou remove o cron do auto_sync.sh
# ============================================================
# Exemplos:
#   ./scripts/install_cron.sh
#   ./scripts/install_cron.sh --schedule "*/5 * * * *" --branch main --env-file /opt/docker/zabbix-8.0/.env
#   ./scripts/install_cron.sh --status
#   ./scripts/install_cron.sh --uninstall
# ============================================================

set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
REPO_DIR="$(cd "${SCRIPT_DIR}/.." && pwd)"
AUTO_SYNC_SCRIPT="${REPO_DIR}/scripts/auto_sync.sh"
LOG_FILE="${REPO_DIR}/logs/auto_sync.log"
CRON_TAG="# zabbix8-auto-sync"

ACTION="install"
SCHEDULE="*/5 * * * *"
BRANCH="main"
ENV_FILE=""
URL=""

while [[ $# -gt 0 ]]; do
    case "$1" in
        --schedule)
            SCHEDULE="$2"
            shift 2
            ;;
        --branch)
            BRANCH="$2"
            shift 2
            ;;
        --env-file)
            ENV_FILE="$2"
            shift 2
            ;;
        --url)
            URL="$2"
            shift 2
            ;;
        --status)
            ACTION="status"
            shift
            ;;
        --uninstall)
            ACTION="uninstall"
            shift
            ;;
        -h|--help)
            sed -n '2,10p' "$0"
            exit 0
            ;;
        *)
            echo "Argumento desconhecido: $1" >&2
            exit 2
            ;;
    esac
done

if ! command -v crontab >/dev/null 2>&1; then
    echo "ERRO: comando 'crontab' não encontrado. Instale o pacote cron (ex.: sudo apt install -y cron)." >&2
    exit 1
fi

case "${ACTION}" in
    status)
        echo "=== Crontab atual (${CRON_TAG}) ==="
        (crontab -l 2>/dev/null | grep -F "${CRON_TAG}") || echo "(nenhum agendamento instalado)"
        echo ""
        echo "=== Status do serviço cron ==="
        systemctl is-active cron 2>/dev/null || service cron status 2>/dev/null || echo "desconhecido"
        echo ""
        echo "=== Últimas 20 linhas de ${LOG_FILE} ==="
        if [[ -f "${LOG_FILE}" ]]; then
            tail -n 20 "${LOG_FILE}"
        else
            echo "(log ainda não criado)"
        fi
        ;;

    uninstall)
        CURRENT="$(crontab -l 2>/dev/null || true)"
        UPDATED="$(printf '%s\n' "${CURRENT}" | grep -vF "${CRON_TAG}" || true)"
        if [[ -z "${UPDATED}" ]]; then
            crontab -r 2>/dev/null || true
        else
            printf '%s\n' "${UPDATED}" | crontab -
        fi
        echo "[install_cron] Agendamento '${CRON_TAG}' removido do crontab."
        ;;

    install)
        chmod +x "${AUTO_SYNC_SCRIPT}"
        mkdir -p "${REPO_DIR}/logs"

        CMD="${AUTO_SYNC_SCRIPT} --branch ${BRANCH}"
        if [[ -n "${ENV_FILE}" ]]; then
            CMD="${CMD} --env-file ${ENV_FILE}"
        fi
        if [[ -n "${URL}" ]]; then
            CMD="${CMD} --url ${URL}"
        fi

        CRON_LINE="${SCHEDULE} ${CMD} >/dev/null 2>&1 ${CRON_TAG}"

        CURRENT="$(crontab -l 2>/dev/null || true)"
        FILTERED="$(printf '%s\n' "${CURRENT}" | grep -vF "${CRON_TAG}" || true)"

        if [[ -n "${FILTERED}" ]]; then
            printf '%s\n%s\n' "${FILTERED}" "${CRON_LINE}" | crontab -
        else
            printf '%s\n' "${CRON_LINE}" | crontab -
        fi

        echo "[install_cron] Agendamento instalado com sucesso:"
        echo "  ${CRON_LINE}"
        echo "[install_cron] Logs serão gravados em: ${LOG_FILE}"
        ;;
esac
