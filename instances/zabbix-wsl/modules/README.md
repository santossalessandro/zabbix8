# Módulos do Zabbix 8.0 — Zabbix WSL (`zabbix-wsl/modules`)

Inventário versionado em cascata dos módulos do Frontend Zabbix 8.0 registrados na instância **Zabbix WSL** (`zabbix-wsl`), montados em modo **somente leitura (`:ro`)**.

## 1. Somatório de Módulos & Widgets

| Categoria | Total | Habilitados | Desabilitados |
| :--- | ---: | ---: | ---: |
| **Módulos Customizados (`/usr/share/zabbix/modules/*`)** | **22** | **11** | 11 |
| **Widgets Nativos (`widgets/*`)** | **33** | **33** | 0 |
| **Total Registrado no Zabbix** | **55** | **44** | 11 |

- **Inventário estruturado:** [`modules-inventory.yaml`](./modules-inventory.yaml) | [`modules.yaml`](./modules.yaml).

## 2. Catálogo de Módulos Customizados

| Status | ID do Manifesto (`manifest.json`) | Diretório (`relative_path`) |
| :---: | :--- | :--- |
| 🟢 Habilitado | `admin.tools` | `modules/AdminTools` |
| 🟢 Habilitado | `admin.tools.audit` | `modules/AdminToolsAudit` |
| 🟢 Habilitado | `admin.tools.discovery` | `modules/AdminToolsDiscovery` |
| 🟢 Habilitado | `admin.tools.homologacao` | `modules/AdminToolsHomologacao` |
| 🟢 Habilitado | `admin.tools.hosts` | `modules/AdminToolsHosts` |
| 🟢 Habilitado | `admin.tools.maps` | `modules/AdminToolsMaps` |
| 🟢 Habilitado | `admin.tools.notifications` | `modules/AdminToolsNotifications` |
| 🟢 Habilitado | `admin.tools.server.admin` | `modules/AdminToolsServerAdmin` |
| 🟢 Habilitado | `admin.tools.ssh.terminal` | `modules/AdminToolsSshTerminal` |
| 🟢 Habilitado | `ai.assistant` | `modules/AiAssistant` |
| 🟢 Habilitado | `gitops.versionamento` | `modules/GitOpsVersionamento` |
| ⚪ Desabilitado | `admin.tools.requests` | `modules/AdminToolsRequests` |
| ⚪ Desabilitado | `admin.tools.templates` | `modules/AdminToolsTemplates` |
| ⚪ Desabilitado | `admin.tools.trigger.review` | `modules/AdminToolsTriggerReview` |
| ⚪ Desabilitado | `admin.tools.user.control` | `modules/AdminToolsUserControl` |
| ⚪ Desabilitado | `auditplus` | `modules/AuditPlus` |
| ⚪ Desabilitado | `centrooperacoes` | `modules/CentroOperacoes` |
| ⚪ Desabilitado | `explorer` | `modules/Explorer` |
| ⚪ Desabilitado | `geomap2` | `modules/GeoMap2` |
| ⚪ Desabilitado | `multiitemvalues` | `modules/MultiItemValues` |
| ⚪ Desabilitado | `sla` | `modules/SLA` |
| ⚪ Desabilitado | `salacontrole` | `modules/SalaControle` |

## 3. Política de Segurança de Módulos (`_ModuloBase_Zabbix8.x`)

1. **Montagem Read-Only (`:ro`):** Diretório `/usr/share/zabbix/modules` imutável em tempo de execução.
2. **Hardening Nginx:** Bloqueio HTTP 403 direto para pastas internas (`actions/`, `views/`, `data/`, `scripts/`, `_backup/`) e extensões sensíveis (`.php`, `.json`, `.yaml`, `.md`, `.sql`, `.env`).
3. **Persistência Isolada & Criptografia:** Dados operacionais do módulo gravados fora do DocumentRoot (`/var/lib/zabbix/gitops/`) ou em banco dedicado com segredos cifrados via **AES-256-GCM**.
