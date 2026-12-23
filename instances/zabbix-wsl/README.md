# Zabbix WSL (`zabbix-wsl`) — Infraestrutura como Código & GitOps Zabbix 8.0.0

Documentação viva e snapshot **GitOps em cascata** da instância **Zabbix WSL** (`zabbix-wsl`), mantida automaticamente pelo módulo nativo **GITOps & Versionamento (Zabbix 8.0.0)** seguindo a mesma arquitetura da raiz do repositório `zabbix8`.

---

## Arquitetura & Integração GitOps da Instância

```mermaid
flowchart LR
    OP["Operador / Analista Zabbix"] -->|UI / API JSON-RPC| FRONT["Zabbix WSL<br/>Zabbix 8.0.0 (nginx/1.30.7 + PHP 8.5.13)"]
    FRONT -->|SQL interno| DB["POSTGRESQL<br/>Database: zabbix8"]
    FRONT -->|Audit Log + Export YAML| MOD["Módulo Nativo<br/>GITOps & Versionamento (:ro)"]
    MOD -->|SSH / HTTPS Atômico| GIT["Repositório Git<br/>instances/zabbix-wsl/"]
    GIT -->|Split Diff + Dry-Run + Rollback| MOD
```

### Resumo de Ambiente & Postura de Segurança

| Componente | Estado Atual na Instância |
| :--- | :--- |
| **Instância / Slug** | **Zabbix WSL** (`zabbix-wsl`) — Zabbix `8.0.0` |
| **Ambiente / SO** | `Docker / OCI Container` · `Alpine Linux v3.24` · Hostname `067c4b4ddf09` |
| **Web Server & PHP** | `nginx/1.30.7 + PHP 8.5.13` (módulos montados em `:ro`) |
| **Banco de Dados** | `POSTGRESQL` (`zabbix8`) |
| **Auditoria de Segurança (P0–P3)** | **15/100** (Risco: **Crítico** — 🔴 1 · 🟠 4 · 🟡 5 · 🔵 1 · 🟢 5/16) |

---

## Painel Consolidado de Características & Somatórios (Atualização Automática)

> Sempre que houver inclusão, exclusão ou alteração em **hosts** (tags, macros, interfaces, templates vinculados) ou **templates** (itens, graphs, discovery rules, triggers, tags, macros, dashboards), os quadros abaixo e os respectivos `README.md` de cada pasta são recalculados automaticamente.

### 1. Características & Somatórios de Hosts ([`hosts/README.md`](./hosts/README.md))

| Indicador de Hosts | Total | Detalhamento |
| :--- | ---: | :--- |
| **Hosts Monitorados** | **2** | Ativos: **2** · Desativados: **0** · Grupos de Host: **1** |
| **Interfaces de Host** | **2** | `Agent: 2 · SNMP: 0 · IPMI: 0 · JMX: 0` |
| **Tags de Host** | **0** | **0** chave(s) distinta(s) de tag nos hosts |
| **Macros de Host** | **0** | `Texto: 0 · Secret: 0 · Vault: 0` *(valores secretos protegidos)* |
| **Templates Vinculados aos Hosts** | **2** | Associações ativas `Host ↔ Template` |
| **Objetos nos Hosts (Itens / Triggers / Graphs / LLD)** | **126** / **70** / **8** / **6** | Itens: `126` · Triggers: `70` · Graphs: `8` · Discovery (LLD): `6` |

### 2. Características & Somatórios de Templates ([`templates/README.md`](./templates/README.md))

| Indicador de Templates | Total | Detalhamento |
| :--- | ---: | :--- |
| **Templates Sincronizados** | **390** | Organizados em **10** pasta(s) de grupo em cascata |
| **Itens de Template (`items`)** | **10163** | Coletas definidas nos templates |
| **Triggers de Template (`triggers`)** | **3594** | Regras de detecção de problemas nos templates |
| **Gráficos de Template (`graphs`)** | **941** | Gráficos definidos nos templates |
| **Regras de Descoberta (`discovery / LLD`)** | **1862** | Low-Level Discovery Rules nos templates |
| **Tags de Template (`tags`)** | **1489** | **3** chave(s) distinta(s) de tag nos templates |
| **Macros de Template (`macros`)** | **7688** | `Texto: 7524 · Secret: 164 · Vault: 0` |
| **Dashboards & Web Scenarios** | **379** / **0** | Dashboards: `379` · Web Scenarios (`httpTests`): `0` |

### 3. Demais Categorias Versionadas na Instância

| Diretório | Escopo | Resumo Atual | Documentação |
| :--- | :--- | :--- | :--- |
| [`modules/`](./modules/) | Módulos Frontend & Widgets (`:ro`) | **22** customizados (**11** ativos) + **33** widgets nativos | [`modules/README.md`](./modules/README.md) |
| [`scripts/`](./scripts/) | Scripts Globais, AlertScripts & ExternalScripts | Catálogo quantitativo e lista completa de scripts | [`scripts/README.md`](./scripts/README.md) |
| [`usuarios/`](./usuarios/) | Usuários, Grupos, Roles & Auditoria | **3** usuário(s) versionado(s) sem senhas | [`usuarios/README.md`](./usuarios/README.md) |
| [`config/`](./config/) | Settings, Auth, Housekeeping, Macros & Proxies | Configurações globais sanitizadas | [`config/README.md`](./config/README.md) |
| [`discovery/`](./discovery/) | Network Discovery & Actions | **6** regra(s)/ação(ões) | [`discovery/README.md`](./discovery/README.md) |
| [`mediatypes/`](./mediatypes/) | Media Types & Webhooks | **40** canal(is) de alerta sanitizado(s) | [`mediatypes/README.md`](./mediatypes/README.md) |
| [`maps/`](./maps/) | Mapas de Rede (`Sysmaps`) | **1** mapa(s) exportado(s) em YAML oficial | [`maps/README.md`](./maps/README.md) |
| [`services-sla/`](./services-sla/) | Árvore de Serviços & SLAs | **0** objeto(s) de serviço/SLA | [`services-sla/README.md`](./services-sla/README.md) |
| [`server_files/`](./server_files/) | Arquivos Locais do Servidor Zabbix | `/etc/zabbix`, Nginx, PHP, scripts e hashes SHA-256 | [`server_files/README.md`](./server_files/README.md) |
| [`infra/`](./infra/) | Infraestrutura, Banco & Segurança P0–P3 | Topologia, runtime e [`SECURITY-AUDIT.md`](./infra/SECURITY-AUDIT.md) | [`infra/README.md`](./infra/README.md) |
| [`auditoria/`](./auditoria/) | Autoria Nominal & Cadeia Cronológica | Correlação `auditlog.get` (`DE → PARA`) | [`auditoria/README.md`](./auditoria/README.md) |
| [`docs/`](./docs/) | Guia de Cenários GitOps & Rollback | Fluxo operacional, RBAC e governança | [`docs/GITOPS-SCENARIOS.md`](./docs/GITOPS-SCENARIOS.md) |

---

## Estrutura em Cascata da Instância (`instances/zabbix-wsl/`)

```text
instances/zabbix-wsl/
├── README.md                        # Visão geral, arquitetura e somatórios consolidados da instância
├── auditoria/
│   ├── README.md                    # Documentação da trilha nominal de auditoria
│   └── ULTIMA-ALTERACAO.md          # Cadeia cronológica DE -> PARA e autores Zabbix do último commit
├── config/
│   ├── README.md                    # Resumo de settings, autenticação, housekeeping, macros e proxies
│   └── *.yaml                       # Configurações globais sanitizadas
├── discovery/
│   ├── README.md                    # Somatório de Network Discovery e Actions
│   └── *.yaml                       # drules.yaml e actions.yaml
├── docs/
│   └── GITOPS-SCENARIOS.md          # Guia completo de operação GitOps, Dry-Run e Rollback seguro
├── hosts/                           # 2 host(s) em cascata por grupo (0 tags, 0 macros, 2 interfaces)
│   ├── README.md                    # Somatórios e inventário detalhado de características por host
│   ├── catalog.json                 # Catálogo programático determinístico de hosts
│   ├── index.yaml                   # Índice rápido de hosts
│   └── <grupo>/<host>.yaml          # Export YAML oficial importável (Dry-Run & Rollback)
├── infra/
│   ├── README.md                    # Arquitetura local, SO, PHP/Web, banco de dados e proxies/HA
│   ├── SECURITY-AUDIT.md            # Relatório executivo P0 -> P3 de hardening e vulnerabilidades
│   └── *.yaml                       # zabbix-runtime, system-runtime, database-summary, security-audit
├── maps/                            # 1 mapa(s) de rede exportado(s)
│   ├── README.md
│   └── *.yaml
├── mediatypes/                      # 40 media type(s) e webhook(s) sanitizado(s)
│   ├── README.md
│   └── mediatypes.yaml
├── modules/                         # 22 módulo(s) customizado(s) (:ro) + 33 widgets nativos
│   ├── README.md                    # Política de segurança (:ro, Nginx 403, AES-256-GCM) e lista completa
│   ├── modules-inventory.yaml       # Inventário estruturado (custom enabled/disabled + widgets)
│   └── modules.yaml
├── scripts/
│   └── README.md                    # Resumo quantitativo e listagem completa de todos os scripts
├── server_files/
│   ├── README.md                    # Inventário de arquivos locais do servidor sanitizados
│   └── ...
├── services-sla/
│   ├── README.md
│   └── *.yaml
├── templates/                       # 390 template(s) em cascata (10163 itens, 3594 triggers, 941 graphs, 1862 LLD)
│   ├── README.md                    # Somatórios globais, tabela por grupo e catálogo completo por template
│   ├── catalog.json                 # Catálogo programático determinístico (UUID, contadores, SHA-256)
│   ├── index.yaml                   # Índice rápido de templates
│   ├── applications/                # 115 template(s) (Templates/Applications)
│   ├── cloud/                       # 50 template(s) (Templates/Cloud)
│   ├── databases/                   # 33 template(s) (Templates/Databases)
│   ├── network-devices/             # 128 template(s) (Templates/Network devices)
│   ├── operating-systems/           # 13 template(s) (Templates/Operating systems)
│   ├── power/                       # 11 template(s) (Templates/Power)
│   ├── san/                         # 9 template(s) (Templates/SAN)
│   ├── server-hardware/             # 29 template(s) (Templates/Server hardware)
│   ├── telephony/                   # 1 template(s) (Templates/Telephony)
│   ├── video-surveillance/          # 1 template(s) (Templates/Video surveillance)
└── usuarios/
    ├── README.md                    # Somatórios de usuários, grupos e roles RBAC
    └── *.yaml
```

---

## Controles de Segurança Aplicados

- **Zero segredos em texto claro:** senhas, tokens, comunidades SNMP sensíveis, chaves PSK e macros secretas são mascarados com `***REDACTED:sha256:<hash10>***` ou omitidos.
- **Commits 100% determinísticos:** ausência total de timestamps voláteis nos YAMLs, JSONs e `README.md`, garantindo zero commits vazios.
- **Autoria nominal auditável:** integração direta com `auditlog.get` registrando o nome do usuário do Zabbix no autor do commit Git e coautores via `Co-authored-by:`.
- **RBAC em duas camadas (`Role E Grupo Zabbix`):** visualização, configurações e execução de **Rollback Real** protegidos pela combinação da Role do Zabbix com grupos de usuários específicos.
