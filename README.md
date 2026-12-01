# Zabbix 8.0 — Infraestrutura como Código & GitOps de Templates

Repositório oficial de documentação da infraestrutura **Zabbix 8.0.0** (Docker + PostgreSQL 15 / TimescaleDB + Nginx Hardened + Proxy + MCP Server) e versionamento **GitOps em cascata** para **Templates (`templates/`)** e **Módulos (`modules/`)**.

---

## Arquitetura da Infraestrutura (5 Containers)

A stack opera na rede bridge isolada **`zabbix_net` (`172.19.0.0/24`)** com IPs fixos, banco de dados sem porta exposta no host e frontend com módulos em modo somente leitura (`:ro`).

```mermaid
flowchart LR
    USER["Operador / Browser"] -->|HTTP 8080| FRONT["zbx-front<br/>172.19.0.4<br/>Nginx + PHP-FPM (:ro modules)"]
    AGENTS["Zabbix Agents"] -->|TCP 10051| SVR["zbx-svr<br/>172.19.0.3<br/>Zabbix Server 8.0"]
    PRX_AG["Agents via Proxy"] -->|TCP 10052 -> 10051| PRX["zbx-prx<br/>172.19.0.5<br/>Proxy Passivo SQLite3"]
    PRX -->|TCP 10051| SVR
    FRONT -->|TCP 10051| SVR
    FRONT -->|SQL 5432 interno| DB["zbx-db<br/>172.19.0.2<br/>PostgreSQL 15 + TimescaleDB"]
    SVR -->|SQL 5432 interno| DB
    MCP["zabbix-mcp<br/>172.19.0.6<br/>MCP Server IA :8443 interno"] -->|API JSON-RPC| FRONT
    GITOPS["GitOps Scripts / Actions"] -->|API Bearer Token| FRONT
```

### Inventário de Serviços e Recursos

| Container | Imagem | IP (`zabbix_net`) | Portas no Host | Volumes / Persistência | Observações Técnicas |
| :--- | :--- | :---: | :---: | :--- | :--- |
| **`zbx-db`** | `timescale/timescaledb:latest-pg15` | `172.19.0.2` | *(nenhuma — interna `5432`)* | `zbx_db_data`, `./infra/init-db.sh:ro` | Banco `zabbix8` (+ `zabbix7`), `--data-checksums`, TimescaleDB ativo, healthcheck `pg_isready` |
| **`zbx-svr`** | `zabbix/zabbix-server-pgsql:latest` | `172.19.0.3` | `10051:10051` | `alertscripts`, `externalscripts`, `modules`, `logs` | `ZBX_CACHESIZE=1G`, `ENABLE_TIMESCALEDB=true`, `nofile=65535`, 5 pollers, 3 trappers, 3 preprocessors, 5 pingers |
| **`zbx-front`** | `zabbix/zabbix-web-nginx-pgsql:latest` | `172.19.0.4` | `8080:8080` *(health `:8081` interno)* | `modules:ro`, `./infra/nginx.conf:ro`, `alertscripts`, `externalscripts`, `logs` | Nginx com bloqueio HTTP 403 para pastas internas e extensões sensíveis; role DB dedicada + chave AES-256-GCM para módulos |
| **`zbx-prx`** | `zabbix/zabbix-proxy-sqlite3:latest` | `172.19.0.5` | `10052:10051` | `zbx_prx_data` | `ZBX_HOSTNAME=zbx-proxy`, `ZBX_PROXYMODE=1` (modo passivo) |
| **`zabbix-mcp`** | `zabbix-mcp-server:latest` (Python 3.11-slim) | `172.19.0.6` | *(nenhuma — interna `8443`)* | Build em `./infra/mcp-server/Dockerfile` | Executa como usuário não-root `mcpuser` (UID 1000), autentica na API via `ZABBIX_API_TOKEN`, healthcheck `/health` |

---

## Estrutura em Cascata do Repositório

```text
zabbix8/
├── docker-compose.yml               # Manifesto completo da stack (sem senhas hardcoded)
├── .env.example                     # Modelo de variáveis de ambiente (copie para .env)
├── .gitignore                       # Protege .env, chaves, instances.yaml e módulos privados
├── instances.example.yaml           # Modelo multi-instância para deploy GitOps de templates
├── infra/
│   ├── README.md                    # Detalhes operacionais, volumes e hardening
│   ├── nginx.conf                   # Hardening Nginx (HTTP 403 em artefatos internos de módulos)
│   ├── init-db.sh                   # Bootstrap PostgreSQL + TimescaleDB (zabbix8 / zabbix7)
│   └── mcp-server/
│       └── Dockerfile               # Imagem enxuta não-root do Zabbix MCP Server
├── templates/                       # 390 templates YAML do Zabbix 8.0.0 em cascata por grupo
│   ├── README.md                    # Índice e resumo dos grupos
│   ├── catalog.json                 # Catálogo programático (UUID, grupos, caminho, SHA-256)
│   ├── applications/                # 115 templates (Templates/Applications)
│   ├── cloud/                       # 50 templates  (Templates/Cloud)
│   ├── databases/                   # 33 templates  (Templates/Databases)
│   ├── network-devices/             # 128 templates (Templates/Network devices)
│   ├── operating-systems/           # 13 templates  (Templates/Operating systems)
│   ├── power/                       # 11 templates  (Templates/Power)
│   ├── san/                         # 9 templates   (Templates/SAN)
│   ├── server-hardware/             # 29 templates  (Templates/Server hardware)
│   ├── telephony/                   # 1 template    (Templates/Telephony)
│   ├── video-surveillance/          # 1 template    (Templates/Video surveillance)
│   └── custom/                      # Reservado para templates customizados da equipe
├── modules/                         # Cascata de módulos do Frontend (:ro)
│   ├── README.md                    # Guia de montagem segura e integração com repos privados
│   ├── modules-inventory.yaml       # Inventário sanitizado (10 habilitados, 11 desabilitados, 33 widgets nativos)
│   └── _example-module/             # Esqueleto padrão Zabbix 8.0 (manifest_version 2.0)
├── docs/
│   └── GITOPS-SCENARIOS.md          # Guia completo: Cenário 1 (CRON Local) vs Cenário 2 (Corporativo)
├── scripts/
│   ├── export_from_master.py        # Exporta templates do Zabbix Master -> cascata YAML limpa
│   ├── deploy_to_instances.py       # Dry-run (importcompare) e Apply (import) multi-instância
│   ├── auto_sync.sh                 # Sincronização automática com flock, Audit Log e git push
│   ├── install_cron.sh              # Instalador/status/remoção do agendamento CRON
│   └── requirements.txt             # Zero dependências obrigatórias (Python 3.8+ stdlib)
└── .github/
    └── workflows/
        ├── capture-master.yml       # Captura periódica/manual do Master -> abre Pull Request
        └── deploy-templates.yml     # PR -> Dry-Run | Merge em main -> Deploy automático
```

---

## Subindo a Infraestrutura Localmente

```bash
# 1. Configure variáveis de ambiente (nunca faça commit do .env)
cp .env.example .env
chmod 600 .env
# Edite .env com senhas fortes e tokens reais

# 2. Suba a stack core (DB + Server + Frontend + Proxy)
docker compose up -d

# 3. (Opcional) Suba também o Zabbix MCP Server (requer mcp_server.py em infra/mcp-server/)
docker compose --profile mcp up -d

# 4. Verifique saúde dos containers
docker compose ps
```

- **Frontend Web:** `http://localhost:8080`
- **Zabbix Server (Trapper/Active):** `localhost:10051`
- **Zabbix Proxy (Passivo):** `localhost:10052`

---

## Fluxo GitOps de Templates (Master → Git → Múltiplas Instâncias)

Este repositório suporta tanto o fluxo **Git-First** (editar o `.yaml` via Pull Request) quanto o fluxo **Zabbix Master → Git → Demais Instâncias**:

1. **Edição no Zabbix Master (ou diretamente no YAML):**
   A equipe ajusta o template na UI do Zabbix Master (homologação/referência) ou edita o arquivo em `templates/<grupo>/<template>.yaml`.
2. **Captura limpa (`export_from_master.py`):**
   ```bash
   export ZABBIX_MASTER_URL="http://127.0.0.1:8080/api_jsonrpc.php"
   export ZABBIX_MASTER_TOKEN="SEU_TOKEN_API_ZABBIX_8"

   python3 scripts/export_from_master.py --clean --show-audit
   git diff
   ```
   O script remove automaticamente o campo volátil `date:` do cabeçalho YAML, garantindo que o `git diff` exiba **apenas alterações reais**.
3. **Validação segura antes de aplicar (`--dry-run`):**
   ```bash
   cp instances.example.yaml instances.yaml
   # Ajuste as instâncias e exporte as variáveis de token correspondentes

   python3 scripts/deploy_to_instances.py \
     --instances instances.yaml \
     --dry-run \
     --files templates/operating-systems/linux-by-zabbix-agent.yaml
   ```
   Executa `configuration.importcompare` na API do Zabbix 8.0 sem modificar nada no destino.
4. **Propagação para todas as instâncias (`--apply`):**
   ```bash
   python3 scripts/deploy_to_instances.py \
     --instances instances.yaml \
     --apply \
     --changed-from-git origin/main
   ```
   Por segurança, `deleteMissing` é **`false` por padrão** (evita remoção acidental de histórico/itens). Para habilitar remoção explícita de itens excluídos no YAML, passe `--delete-missing`.

### Cenários de Sincronização Automática (Escolha o seu)

Este repositório oferece **2 modelos prontos** — consulte o guia detalhado e comparativo em **[`docs/GITOPS-SCENARIOS.md`](./docs/GITOPS-SCENARIOS.md)**:

| Cenário | Como funciona | Quando usar | Ativação rápida |
| :--- | :--- | :--- | :--- |
| **Cenário 1 — Script + CRON (Local)** | [`scripts/auto_sync.sh`](./scripts/auto_sync.sh) agendado via `crontab` detecta alterações no Zabbix a cada 5 min, grava autor do Audit Log e envia para o Git automaticamente | Laboratório, WSL, VM dedicada ou servidor Linux único | `./scripts/install_cron.sh --schedule "*/5 * * * *" --branch main` |
| **Cenário 2 — Padrão Corporativo (CI/CD + Runner)** | Workflows [`.github/workflows/capture-master.yml`](./.github/workflows/capture-master.yml) e [`.github/workflows/deploy-templates.yml`](./.github/workflows/deploy-templates.yml) rodando em **Self-Hosted Runner** interno com PR obrigatório, Dry-Run automático e deploy multi-instância | Produção corporativa, múltiplos Zabbix e governança/GMUD | Ver passo a passo em [`docs/GITOPS-SCENARIOS.md`](./docs/GITOPS-SCENARIOS.md#cenário-2--padrão-corporativo-github-actions--azure-devops--self-hosted-runner) |

> **Comandos rápidos do Cenário 1 (CRON):**
> ```bash
> ./scripts/auto_sync.sh --dry-run        # Testar detecção sem fazer commit/push
> ./scripts/install_cron.sh               # Instalar cron a cada 5 minutos
> ./scripts/install_cron.sh --status      # Conferir cron ativo e últimos logs
> ./scripts/install_cron.sh --uninstall   # Remover agendamento
> ```

---

## Controles de Segurança Aplicados

- **Zero segredos versionados:** `.env`, `instances.yaml`, chaves e tokens são bloqueados no `.gitignore`.
- **Banco de dados isolado:** `zbx-db` (PostgreSQL 15 + TimescaleDB) não expõe porta no host.
- **MCP Server isolado:** `zabbix-mcp` não expõe porta no host e roda como `mcpuser` (UID 1000).
- **Módulos imutáveis em runtime:** volume montado em `:ro` + regras HTTP 403 no [`infra/nginx.conf`](./infra/nginx.conf).
- **Módulos corporativos/privados protegidos:** o diretório [`modules/`](./modules/) versiona apenas documentação, inventário sanitizado e esqueleto de exemplo (`_example-module/`).
