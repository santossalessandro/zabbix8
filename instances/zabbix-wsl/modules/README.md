# Módulos do Zabbix 8.0 — Zabbix WSL (`zabbix-wsl/modules`)

Inventário versionado em cascata dos módulos do Frontend Zabbix 8.0 registrados na instância **Zabbix WSL** (`zabbix-wsl`), montados em modo **somente leitura (`:ro`)**.

## 1. Resumo Quantitativo de Módulos & Widgets

| Categoria | Total | Habilitados | Desabilitados |
| :--- | ---: | ---: | ---: |
| **Módulos Customizados (`/usr/share/zabbix/modules/*`)** | **22** | **11** | 11 |
| **Widgets Nativos (`widgets/*`)** | **33** | **33** | 0 |
| **Total Geral Registrado no Zabbix** | **55** | **44** | 11 |

- **Inventário estruturado:** [`modules-inventory.yaml`](./modules-inventory.yaml) | [`modules.yaml`](./modules.yaml).

## 2. Listagem Completa — Módulos Customizados (22)

| # | Status | ID do Manifesto (`manifest.json`) | Diretório (`relative_path`) |
| ---: | :---: | :--- | :--- |
| 1 | 🟢 Habilitado | `admin.tools` | `modules/AdminTools` |
| 2 | 🟢 Habilitado | `admin.tools.audit` | `modules/AdminToolsAudit` |
| 3 | 🟢 Habilitado | `admin.tools.discovery` | `modules/AdminToolsDiscovery` |
| 4 | 🟢 Habilitado | `admin.tools.homologacao` | `modules/AdminToolsHomologacao` |
| 5 | 🟢 Habilitado | `admin.tools.hosts` | `modules/AdminToolsHosts` |
| 6 | 🟢 Habilitado | `admin.tools.maps` | `modules/AdminToolsMaps` |
| 7 | 🟢 Habilitado | `admin.tools.notifications` | `modules/AdminToolsNotifications` |
| 8 | 🟢 Habilitado | `admin.tools.server.admin` | `modules/AdminToolsServerAdmin` |
| 9 | 🟢 Habilitado | `admin.tools.ssh.terminal` | `modules/AdminToolsSshTerminal` |
| 10 | 🟢 Habilitado | `ai.assistant` | `modules/AiAssistant` |
| 11 | 🟢 Habilitado | `gitops.versionamento` | `modules/GitOpsVersionamento` |
| 12 | ⚪ Desabilitado | `admin.tools.requests` | `modules/AdminToolsRequests` |
| 13 | ⚪ Desabilitado | `admin.tools.templates` | `modules/AdminToolsTemplates` |
| 14 | ⚪ Desabilitado | `admin.tools.trigger.review` | `modules/AdminToolsTriggerReview` |
| 15 | ⚪ Desabilitado | `admin.tools.user.control` | `modules/AdminToolsUserControl` |
| 16 | ⚪ Desabilitado | `auditplus` | `modules/AuditPlus` |
| 17 | ⚪ Desabilitado | `centrooperacoes` | `modules/CentroOperacoes` |
| 18 | ⚪ Desabilitado | `explorer` | `modules/Explorer` |
| 19 | ⚪ Desabilitado | `geomap2` | `modules/GeoMap2` |
| 20 | ⚪ Desabilitado | `multiitemvalues` | `modules/MultiItemValues` |
| 21 | ⚪ Desabilitado | `sla` | `modules/SLA` |
| 22 | ⚪ Desabilitado | `salacontrole` | `modules/SalaControle` |

## 3. Listagem Completa — Widgets Nativos (`widgets/*` — 33)

| # | Status | ID do Widget (`manifest.json`) | Diretório (`relative_path`) |
| ---: | :---: | :--- | :--- |
| 1 | 🟢 Habilitado | `actionlog` | `widgets/actionlog` |
| 2 | 🟢 Habilitado | `clock` | `widgets/clock` |
| 3 | 🟢 Habilitado | `discovery` | `widgets/discovery` |
| 4 | 🟢 Habilitado | `favgraphs` | `widgets/favgraphs` |
| 5 | 🟢 Habilitado | `favmaps` | `widgets/favmaps` |
| 6 | 🟢 Habilitado | `gauge` | `widgets/gauge` |
| 7 | 🟢 Habilitado | `geomap` | `widgets/geomap` |
| 8 | 🟢 Habilitado | `graph` | `widgets/graph` |
| 9 | 🟢 Habilitado | `graphprototype` | `widgets/graphprototype` |
| 10 | 🟢 Habilitado | `honeycomb` | `widgets/honeycomb` |
| 11 | 🟢 Habilitado | `hostavail` | `widgets/hostavail` |
| 12 | 🟢 Habilitado | `hostcard` | `widgets/hostcard` |
| 13 | 🟢 Habilitado | `hostnavigator` | `widgets/hostnavigator` |
| 14 | 🟢 Habilitado | `item` | `widgets/item` |
| 15 | 🟢 Habilitado | `itemcard` | `widgets/itemcard` |
| 16 | 🟢 Habilitado | `itemhistory` | `widgets/itemhistory` |
| 17 | 🟢 Habilitado | `itemnavigator` | `widgets/itemnavigator` |
| 18 | 🟢 Habilitado | `map` | `widgets/map` |
| 19 | 🟢 Habilitado | `navtree` | `widgets/navtree` |
| 20 | 🟢 Habilitado | `piechart` | `widgets/piechart` |
| 21 | 🟢 Habilitado | `problemhosts` | `widgets/problemhosts` |
| 22 | 🟢 Habilitado | `problems` | `widgets/problems` |
| 23 | 🟢 Habilitado | `problemsbysv` | `widgets/problemsbysv` |
| 24 | 🟢 Habilitado | `scatterplot` | `widgets/scatterplot` |
| 25 | 🟢 Habilitado | `slareport` | `widgets/slareport` |
| 26 | 🟢 Habilitado | `svggraph` | `widgets/svggraph` |
| 27 | 🟢 Habilitado | `systeminfo` | `widgets/systeminfo` |
| 28 | 🟢 Habilitado | `tophosts` | `widgets/tophosts` |
| 29 | 🟢 Habilitado | `topitems` | `widgets/topitems` |
| 30 | 🟢 Habilitado | `toptriggers` | `widgets/toptriggers` |
| 31 | 🟢 Habilitado | `trigover` | `widgets/trigover` |
| 32 | 🟢 Habilitado | `url` | `widgets/url` |
| 33 | 🟢 Habilitado | `web` | `widgets/web` |

## 4. Política de Segurança de Módulos (`_ModuloBase_Zabbix8.x`)

1. **Montagem Read-Only (`:ro`):** Diretório `/usr/share/zabbix/modules` imutável em tempo de execução.
2. **Hardening Nginx:** Bloqueio HTTP 403 direto para pastas internas (`actions/`, `views/`, `data/`, `scripts/`, `_backup/`) e extensões sensíveis (`.php`, `.json`, `.yaml`, `.md`, `.sql`, `.env`).
3. **Persistência Isolada & Criptografia:** Dados operacionais do módulo gravados fora do DocumentRoot (`/var/lib/zabbix/gitops/`) ou em banco dedicado com segredos cifrados via **AES-256-GCM**.
