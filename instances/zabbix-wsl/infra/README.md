# Documentação de Infraestrutura — Zabbix WSL (`zabbix-wsl`)

> Mapeamento automático de arquitetura, ambiente de servidor, banco de dados e postura de segurança gerado pelo módulo nativo **GITOps & Versionamento (Zabbix 8.0)**.

## 1. Visão Geral do Zabbix

- **Versão do Zabbix:** `8.0.0`
- **Hostname:** `067c4b4ddf09`
- **Execução em Container:** Sim (Docker/OCI)
- **Sistema Operacional:** `Alpine Linux v3.24`
- **Kernel:** `Linux 6.18.58.1-microsoft-standard-WSL2 x86_64`
- **CPU / Memória:** `8 vCPU(s)` | `7798 MB RAM`
- **Servidor Web / PHP:** `nginx/1.30.7` | `PHP 8.5.13`

## 2. Inventário de Objetos Zabbix

| Recurso | Quantidade |
| :--- | ---: |
| Hosts Monitorados | 2 |
| Templates | 390 |
| Itens Coletados (Global) | 10289 |
| Triggers (Global) | 3664 |
| Usuários | 3 |
| Media Types | 40 |
| Regras de Network Discovery | 1 |
| Mapas de Rede | 1 |
| Módulos Registrados | 55 |

### 2.1 Somatórios Detalhados de Características (Hosts & Templates)

| Escopo | Indicador | Total |
| :--- | :--- | ---: |
| **Hosts** | Tags de Host (`tags`) | 0 (0 chaves distintas) |
| **Hosts** | Macros de Host (`macros`) | 0 (Texto: 0 · Secret: 0 · Vault: 0) |
| **Hosts** | Interfaces (`Agent / SNMP / IPMI / JMX`) | 2 (2 / 0 / 0 / 0) |
| **Hosts** | Templates Vinculados em Hosts | 2 |

## 3. Topologia de Proxies & Cluster HA

- Nenhum Zabbix Proxy registrado via API nesta instância.
- Cluster HA: modo Standalone (1 nó).

## 4. Banco de Dados

- **Tipo:** `POSTGRESQL`
- **Host / Porta:** `zbx-db:5432`
- **Database Zabbix:** `zabbix8` | **Database Módulos:** `SQLite (gitops_versionamento.sqlite)`
- **TLS para o Banco:** Desabilitado
- **Versão Engine:** `SQLite 3.54.1`

## 5. Verificação de Segurança & Vulnerabilidades (Protocolo P0 → P3)

- **Score de Segurança:** **15/100** (Nível de Risco: **Crítico**)
- **Achados:** 🔴 1 Crítico(s) | 🟠 4 Alto(s) | 🟡 5 Médio(s) | 🔵 1 Baixo(s) | 🟢 5 Aprovado(s)
- **Relatório completo:** [`SECURITY-AUDIT.md`](./SECURITY-AUDIT.md) | [`security-audit.yaml`](./security-audit.yaml)

## 6. Resumo Quantitativo & Listagem Completa de Elementos da Infraestrutura

| Grupo de Elementos | Total na Instância | Documentação Dedicada |
| :--- | ---: | :--- |
| **Hosts Monitorados** | **2** | [`../hosts/README.md`](../hosts/README.md) |
| **Templates Sincronizados** | **0** | [`../templates/README.md`](../templates/README.md) |
| **Módulos Customizados + Widgets Nativos** | **55** (22 + 33) | [`../modules/README.md`](../modules/README.md) |
| **Scripts (Globais + AlertScripts + ExternalScripts)** | **3** (3 + 0) | [`../scripts/README.md`](../scripts/README.md) |
| **Proxies / Nós HA / Extensões DB / Extensões PHP** | **0** / **0** / **0** / **34** | [`./zabbix-runtime.yaml`](./zabbix-runtime.yaml) · [`./system-runtime.yaml`](./system-runtime.yaml) |

### 6.1 Extensões PHP Carregadas (34)

`Core`, `Reflection`, `SPL`, `SimpleXML`, `Zend OPcache`, `bcmath`, `cgi-fcgi`, `ctype`, `curl`, `date`, `dom`, `fileinfo`, `filter`, `gd`, `gettext`, `hash`, `json`, `ldap`, `lexbor`, `libxml`, `mbstring`, `openssl`, `pcre`, `pgsql`, `random`, `readline`, `session`, `sockets`, `sqlite3`, `standard`, `uri`, `xmlreader`, `xmlwriter`, `zlib`

### 6.2 Todos os Hosts Monitorados (2)

| # | Host Técnico | Nome Visível | Status | Grupo(s) | Interfaces | Templates Vinculados | Tags / Macros | YAML |
| ---: | :--- | :--- | :---: | :--- | :--- | :--- | :---: | :--- |
| 1 | `TESTE ALESSANDRO` | **TESTE ALESSANDRO** | 🟢 Ativo | Zabbix servers | Agent 127.0.0.1:10050 | 0 | 0 / 0 | [`hosts/zabbix_servers/teste_alessandro.yaml`](../hosts/zabbix_servers/teste_alessandro.yaml) |
| 2 | `Zabbix server` | **Zabbix server** | 🟢 Ativo | Zabbix servers | Agent 127.0.0.1:10050 | Linux by Zabbix agent, Zabbix server health | 0 / 0 | [`hosts/zabbix_servers/zabbix_server.yaml`](../hosts/zabbix_servers/zabbix_server.yaml) |

### 6.3 Todos os Módulos Customizados & Widgets (55)

| # | Tipo | Status | ID (`manifest.json`) | Diretório (`relative_path`) |
| ---: | :--- | :---: | :--- | :--- |
| 1 | Módulo Customizado | 🟢 Habilitado | `admin.tools` | `modules/AdminTools` |
| 2 | Módulo Customizado | 🟢 Habilitado | `admin.tools.audit` | `modules/AdminToolsAudit` |
| 3 | Módulo Customizado | 🟢 Habilitado | `admin.tools.discovery` | `modules/AdminToolsDiscovery` |
| 4 | Módulo Customizado | 🟢 Habilitado | `admin.tools.homologacao` | `modules/AdminToolsHomologacao` |
| 5 | Módulo Customizado | 🟢 Habilitado | `admin.tools.hosts` | `modules/AdminToolsHosts` |
| 6 | Módulo Customizado | 🟢 Habilitado | `admin.tools.maps` | `modules/AdminToolsMaps` |
| 7 | Módulo Customizado | 🟢 Habilitado | `admin.tools.notifications` | `modules/AdminToolsNotifications` |
| 8 | Módulo Customizado | 🟢 Habilitado | `admin.tools.server.admin` | `modules/AdminToolsServerAdmin` |
| 9 | Módulo Customizado | 🟢 Habilitado | `admin.tools.ssh.terminal` | `modules/AdminToolsSshTerminal` |
| 10 | Módulo Customizado | 🟢 Habilitado | `ai.assistant` | `modules/AiAssistant` |
| 11 | Módulo Customizado | 🟢 Habilitado | `gitops.versionamento` | `modules/GitOpsVersionamento` |
| 12 | Módulo Customizado | ⚪ Desabilitado | `admin.tools.requests` | `modules/AdminToolsRequests` |
| 13 | Módulo Customizado | ⚪ Desabilitado | `admin.tools.templates` | `modules/AdminToolsTemplates` |
| 14 | Módulo Customizado | ⚪ Desabilitado | `admin.tools.trigger.review` | `modules/AdminToolsTriggerReview` |
| 15 | Módulo Customizado | ⚪ Desabilitado | `admin.tools.user.control` | `modules/AdminToolsUserControl` |
| 16 | Módulo Customizado | ⚪ Desabilitado | `auditplus` | `modules/AuditPlus` |
| 17 | Módulo Customizado | ⚪ Desabilitado | `centrooperacoes` | `modules/CentroOperacoes` |
| 18 | Módulo Customizado | ⚪ Desabilitado | `explorer` | `modules/Explorer` |
| 19 | Módulo Customizado | ⚪ Desabilitado | `geomap2` | `modules/GeoMap2` |
| 20 | Módulo Customizado | ⚪ Desabilitado | `multiitemvalues` | `modules/MultiItemValues` |
| 21 | Módulo Customizado | ⚪ Desabilitado | `sla` | `modules/SLA` |
| 22 | Módulo Customizado | ⚪ Desabilitado | `salacontrole` | `modules/SalaControle` |
| 23 | Widget Nativo | 🟢 Habilitado | `actionlog` | `widgets/actionlog` |
| 24 | Widget Nativo | 🟢 Habilitado | `clock` | `widgets/clock` |
| 25 | Widget Nativo | 🟢 Habilitado | `discovery` | `widgets/discovery` |
| 26 | Widget Nativo | 🟢 Habilitado | `favgraphs` | `widgets/favgraphs` |
| 27 | Widget Nativo | 🟢 Habilitado | `favmaps` | `widgets/favmaps` |
| 28 | Widget Nativo | 🟢 Habilitado | `gauge` | `widgets/gauge` |
| 29 | Widget Nativo | 🟢 Habilitado | `geomap` | `widgets/geomap` |
| 30 | Widget Nativo | 🟢 Habilitado | `graph` | `widgets/graph` |
| 31 | Widget Nativo | 🟢 Habilitado | `graphprototype` | `widgets/graphprototype` |
| 32 | Widget Nativo | 🟢 Habilitado | `honeycomb` | `widgets/honeycomb` |
| 33 | Widget Nativo | 🟢 Habilitado | `hostavail` | `widgets/hostavail` |
| 34 | Widget Nativo | 🟢 Habilitado | `hostcard` | `widgets/hostcard` |
| 35 | Widget Nativo | 🟢 Habilitado | `hostnavigator` | `widgets/hostnavigator` |
| 36 | Widget Nativo | 🟢 Habilitado | `item` | `widgets/item` |
| 37 | Widget Nativo | 🟢 Habilitado | `itemcard` | `widgets/itemcard` |
| 38 | Widget Nativo | 🟢 Habilitado | `itemhistory` | `widgets/itemhistory` |
| 39 | Widget Nativo | 🟢 Habilitado | `itemnavigator` | `widgets/itemnavigator` |
| 40 | Widget Nativo | 🟢 Habilitado | `map` | `widgets/map` |
| 41 | Widget Nativo | 🟢 Habilitado | `navtree` | `widgets/navtree` |
| 42 | Widget Nativo | 🟢 Habilitado | `piechart` | `widgets/piechart` |
| 43 | Widget Nativo | 🟢 Habilitado | `problemhosts` | `widgets/problemhosts` |
| 44 | Widget Nativo | 🟢 Habilitado | `problems` | `widgets/problems` |
| 45 | Widget Nativo | 🟢 Habilitado | `problemsbysv` | `widgets/problemsbysv` |
| 46 | Widget Nativo | 🟢 Habilitado | `scatterplot` | `widgets/scatterplot` |
| 47 | Widget Nativo | 🟢 Habilitado | `slareport` | `widgets/slareport` |
| 48 | Widget Nativo | 🟢 Habilitado | `svggraph` | `widgets/svggraph` |
| 49 | Widget Nativo | 🟢 Habilitado | `systeminfo` | `widgets/systeminfo` |
| 50 | Widget Nativo | 🟢 Habilitado | `tophosts` | `widgets/tophosts` |
| 51 | Widget Nativo | 🟢 Habilitado | `topitems` | `widgets/topitems` |
| 52 | Widget Nativo | 🟢 Habilitado | `toptriggers` | `widgets/toptriggers` |
| 53 | Widget Nativo | 🟢 Habilitado | `trigover` | `widgets/trigover` |
| 54 | Widget Nativo | 🟢 Habilitado | `url` | `widgets/url` |
| 55 | Widget Nativo | 🟢 Habilitado | `web` | `widgets/web` |

### 6.4 Todos os Scripts (Globais + Servidor — 3)

| # | Origem | Nome / Arquivo | Tipo / Caminho |
| ---: | :--- | :--- | :--- |
| 1 | Global Zabbix (`Alerts → Scripts`) | **Detect operating system** | ID `3` |
| 2 | Global Zabbix (`Alerts → Scripts`) | **Ping** | ID `1` |
| 3 | Global Zabbix (`Alerts → Scripts`) | **Traceroute** | ID `2` |

### 6.5 Todos os Templates Sincronizados (0)

| # | Template | Grupo | Itens / Triggers / Graphs / LLD | Tags / Macros | YAML |
| ---: | :--- | :--- | :---: | :---: | :--- |
| 0 | *(nenhum)* | - | 0 / 0 / 0 / 0 | 0 / 0 | - |

## 7. Diretórios Versionados nesta Instância

- [`../config/README.md`](../config/README.md) — Configurações globais, autenticação, housekeeping, macros, proxies e scripts globais
- [`../usuarios/README.md`](../usuarios/README.md) — Usuários, grupos, roles e auditoria sanitizada de alterações de senhas/tokens
- [`../templates/README.md`](../templates/README.md) · [`../hosts/README.md`](../hosts/README.md) · [`../maps/README.md`](../maps/README.md) — Exports YAML oficiais importáveis pelo Zabbix (Dry-Run & Rollback)
- [`../modules/README.md`](../modules/README.md) · [`../scripts/README.md`](../scripts/README.md) · [`../mediatypes/README.md`](../mediatypes/README.md) · [`../services-sla/README.md`](../services-sla/README.md) · [`../discovery/README.md`](../discovery/README.md)
- [`../server_files/README.md`](../server_files/README.md) — Arquivos locais do servidor (`/etc/zabbix`, `/etc/nginx`, `/etc/php*`, `alertscripts`, `externalscripts`, inventário SHA-256 dos módulos e overrides locais — 100% sanitizados)
- [`./SECURITY-AUDIT.md`](./SECURITY-AUDIT.md) — Relatório executivo P0–P3 de hardening e vulnerabilidades
