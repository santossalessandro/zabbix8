# Infraestrutura Zabbix 8.0 (`zabbix8/infra`)

Este diretório armazena os artefatos de configuração, bootstrap e hardening utilizados pelo [`../docker-compose.yml`](../docker-compose.yml).

## Arquivos

| Arquivo | Destino no Container | Finalidade |
| :--- | :--- | :--- |
| [`nginx.conf`](./nginx.conf) | `zbx-front:/etc/zabbix/nginx.conf:ro` | Hardening do Nginx na porta `8080` (bloqueio HTTP 403 para pastas internas e extensões sensíveis em `/modules/`) + endpoint interno de healthcheck na porta `8081` (`/ping`, `/status`). |
| [`init-db.sh`](./init-db.sh) | `zbx-db:/docker-entrypoint-initdb.d/init-db.sh:ro` | Ativa a extensão `timescaledb` no banco `zabbix8` (e cria o banco auxiliar `zabbix7` com TimescaleDB). |
| [`mcp-server/Dockerfile`](./mcp-server/Dockerfile) | Build da imagem `zabbix-mcp-server:latest` | Container Python 3.11-slim rodando como `mcpuser` (UID 1000) com healthcheck em `http://localhost:8443/health`. |

## Parâmetros de Tuning Aplicados no Zabbix Server (`zbx-svr`)

- `ZBX_CACHESIZE=1G` — Cache de configuração dimensionado para catálogo completo de templates e crescimento de hosts.
- `ENABLE_TIMESCALEDB=true` — Integração nativa com hypertables e compressão do TimescaleDB.
- `ulimits.nofile=65535` — Limite elevado de descritores de arquivo para alta concorrência de conexões.
- `ZBX_STARTPOLLERS=5`, `ZBX_STARTTRAPPERS=3`, `ZBX_STARTPREPROCESSORS=3`, `ZBX_STARTPOLLERSUNREACHABLE=2`, `ZBX_STARTPINGERS=5`.

## Hardening do Frontend (`zbx-front`)

1. **Mount Read-Only (`:ro`):** impede escrita em `/usr/share/zabbix/modules` pelo processo PHP-FPM/Nginx.
2. **Bloqueio de paths internos no Nginx:** requisições HTTP para `actions/`, `views/`, `data/`, `bin/`, `tests/`, `scripts/`, `_backup/`, `mcp-server/` ou arquivos `.json`, `.sql`, `.conf`, `.env`, `.php`, `.py`, `.sh`, `.yml`, `.yaml`, `.log`, `.md`, `.bak*` retornam `403 Forbidden`.
3. **Princípio do menor privilégio:** módulos que acessam banco usam `ZBX_MODULES_DB_USER` + `ZBX_MODULES_DB_PASSWORD` e criptografam segredos com `ZABBIX_MODULE_MASTER_KEY` (AES-256-GCM).
