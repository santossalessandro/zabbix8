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
| **Templates** | Itens de Template (`items`) | 10163 |
| **Templates** | Triggers de Template (`triggers`) | 3594 |
| **Templates** | Gráficos de Template (`graphs`) | 941 |
| **Templates** | Regras de Descoberta (`discovery / LLD`) | 1862 |
| **Templates** | Tags de Template (`tags`) | 1489 (3 chaves distintas) |
| **Templates** | Macros de Template (`macros`) | 7688 |
| **Templates** | Dashboards & Web Scenarios | 379 / 0 |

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
| **Templates Sincronizados** | **390** | [`../templates/README.md`](../templates/README.md) |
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

### 6.5 Todos os Templates Sincronizados (390)

| # | Template | Grupo | Itens / Triggers / Graphs / LLD | Tags / Macros | YAML |
| ---: | :--- | :--- | :---: | :---: | :--- |
| 1 | **Acronis Cyber Protect Cloud by HTTP** (`Acronis Cyber Protect Cloud by HTTP`) | `applications` | `3 / 0 / 0 / 1` | `6 / 6` | [`acronis_cyber_protect_cloud_by_http.yaml`](../templates/applications/acronis_cyber_protect_cloud_by_http.yaml) |
| 2 | **Acronis Cyber Protect Cloud MSP by HTTP** (`Acronis Cyber Protect Cloud MSP by HTTP`) | `applications` | `9 / 0 / 1 / 3` | `6 / 27` | [`acronis_cyber_protect_cloud_msp_by_http.yaml`](../templates/applications/acronis_cyber_protect_cloud_msp_by_http.yaml) |
| 3 | **Apache ActiveMQ by JMX** (`Apache ActiveMQ by JMX`) | `applications` | `0 / 0 / 0 / 2` | `3 / 31` | [`apache_activemq_by_jmx.yaml`](../templates/applications/apache_activemq_by_jmx.yaml) |
| 4 | **Apache by HTTP** (`Apache by HTTP`) | `applications` | `22 / 5 / 3 / 1` | `3 / 5` | [`apache_by_http.yaml`](../templates/applications/apache_by_http.yaml) |
| 5 | **Apache by Zabbix agent** (`Apache by Zabbix agent`) | `applications` | `23 / 2 / 3 / 2` | `3 / 7` | [`apache_by_zabbix_agent.yaml`](../templates/applications/apache_by_zabbix_agent.yaml) |
| 6 | **Apache by Zabbix agent active** (`Apache by Zabbix agent active`) | `applications` | `23 / 2 / 3 / 2` | `3 / 7` | [`apache_by_zabbix_agent_active.yaml`](../templates/applications/apache_by_zabbix_agent_active.yaml) |
| 7 | **Apache Kafka by JMX** (`Apache Kafka by JMX`) | `applications` | `62 / 11 / 9 / 3` | `3 / 6` | [`apache_kafka_by_jmx.yaml`](../templates/applications/apache_kafka_by_jmx.yaml) |
| 8 | **Apache Tomcat by JMX** (`Apache Tomcat by JMX`) | `applications` | `1 / 1 / 0 / 4` | `4 / 10` | [`apache_tomcat_by_jmx.yaml`](../templates/applications/apache_tomcat_by_jmx.yaml) |
| 9 | **Aranet Cloud** (`Aranet Cloud`) | `applications` | `2 / 0 / 0 / 21` | `4 / 18` | [`aranet_cloud.yaml`](../templates/applications/aranet_cloud.yaml) |
| 10 | **Ceph by Zabbix agent 2** (`Ceph by Zabbix agent 2`) | `applications` | `51 / 4 / 5 / 2` | `2 / 4` | [`ceph_by_zabbix_agent_2.yaml`](../templates/applications/ceph_by_zabbix_agent_2.yaml) |
| 11 | **Cisco Meraki dashboard by HTTP** (`Cisco Meraki dashboard by HTTP`) | `applications` | `2 / 1 / 0 / 2` | `7 / 11` | [`cisco_meraki_dashboard_by_http.yaml`](../templates/applications/cisco_meraki_dashboard_by_http.yaml) |
| 12 | **Cisco Meraki device by HTTP** (`Cisco Meraki device by HTTP`) | `applications` | `17 / 5 / 0 / 1` | `7 / 14` | [`cisco_meraki_device_by_http.yaml`](../templates/applications/cisco_meraki_device_by_http.yaml) |
| 13 | **Cisco Meraki organization by HTTP** (`Cisco Meraki organization by HTTP`) | `applications` | `30 / 8 / 0 / 7` | `7 / 33` | [`cisco_meraki_organization_by_http.yaml`](../templates/applications/cisco_meraki_organization_by_http.yaml) |
| 14 | **Cisco SD-WAN by HTTP** (`Cisco SD-WAN by HTTP`) | `applications` | `10 / 2 / 0 / 1` | `4 / 9` | [`cisco_sd-wan_by_http.yaml`](../templates/applications/cisco_sd-wan_by_http.yaml) |
| 15 | **Cisco SD-WAN device by HTTP** (`Cisco SD-WAN device by HTTP`) | `applications` | `34 / 14 / 6 / 3` | `4 / 19` | [`cisco_sd-wan_device_by_http.yaml`](../templates/applications/cisco_sd-wan_device_by_http.yaml) |
| 16 | **Claude API by HTTP** (`Claude API by HTTP`) | `applications` | `23 / 8 / 1 / 2` | `3 / 19` | [`claude_api_by_http.yaml`](../templates/applications/claude_api_by_http.yaml) |
| 17 | **Cloudflare by HTTP** (`Cloudflare by HTTP`) | `applications` | `26 / 2 / 7 / 0` | `4 / 6` | [`cloudflare_by_http.yaml`](../templates/applications/cloudflare_by_http.yaml) |
| 18 | **Control-M enterprise manager by HTTP** (`Control-M enterprise manager by HTTP`) | `applications` | `2 / 0 / 0 / 2` | `4 / 2` | [`control-m_enterprise_manager_by_http.yaml`](../templates/applications/control-m_enterprise_manager_by_http.yaml) |
| 19 | **Control-M server by HTTP** (`Control-M server by HTTP`) | `applications` | `9 / 4 / 2 / 2` | `4 / 3` | [`control-m_server_by_http.yaml`](../templates/applications/control-m_server_by_http.yaml) |
| 20 | **Docker by Zabbix agent 2** (`Docker by Zabbix agent 2`) | `applications` | `44 / 3 / 5 / 2` | `6 / 4` | [`docker_by_zabbix_agent_2.yaml`](../templates/applications/docker_by_zabbix_agent_2.yaml) |
| 21 | **Domain RDAP by HTTP** (`Domain RDAP by HTTP`) | `applications` | `2 / 1 / 0 / 1` | `2 / 7` | [`domain_rdap_by_http.yaml`](../templates/applications/domain_rdap_by_http.yaml) |
| 22 | **Elasticsearch Cluster by HTTP** (`Elasticsearch Cluster by HTTP`) | `applications` | `23 / 13 / 1 / 1` | `4 / 13` | [`elasticsearch_cluster_by_http.yaml`](../templates/applications/elasticsearch_cluster_by_http.yaml) |
| 23 | **Envoy Proxy by HTTP** (`Envoy Proxy by HTTP`) | `applications` | `29 / 4 / 7 / 3` | `2 / 3` | [`envoy_proxy_by_http.yaml`](../templates/applications/envoy_proxy_by_http.yaml) |
| 24 | **Envoy Proxy by OTLP** (`Envoy Proxy by OTLP`) | `applications` | `45 / 18 / 2 / 0` | `2 / 17` | [`envoy_proxy_by_otlp.yaml`](../templates/applications/envoy_proxy_by_otlp.yaml) |
| 25 | **Etcd by HTTP** (`Etcd by HTTP`) | `applications` | `38 / 12 / 7 / 2` | `2 / 14` | [`etcd_by_http.yaml`](../templates/applications/etcd_by_http.yaml) |
| 26 | **Generic Java JMX** (`Generic Java JMX`) | `applications` | `22 / 7 / 3 / 2` | `2 / 13` | [`generic_java_jmx.yaml`](../templates/applications/generic_java_jmx.yaml) |
| 27 | **Generic OpenTelemetry by OTLP** (`Generic OpenTelemetry by OTLP`) | `applications` | `16 / 6 / 0 / 0` | `3 / 8` | [`generic_opentelemetry_by_otlp.yaml`](../templates/applications/generic_opentelemetry_by_otlp.yaml) |
| 28 | **GitHub organization by HTTP** (`GitHub organization by HTTP`) | `applications` | `21 / 1 / 0 / 6` | `5 / 24` | [`github_organization_by_http.yaml`](../templates/applications/github_organization_by_http.yaml) |
| 29 | **GitHub repository by HTTP** (`GitHub repository by HTTP`) | `applications` | `23 / 6 / 5 / 4` | `5 / 31` | [`github_repository_by_http.yaml`](../templates/applications/github_repository_by_http.yaml) |
| 30 | **GitLab by HTTP** (`GitLab by HTTP`) | `applications` | `43 / 9 / 5 / 2` | `4 / 9` | [`gitlab_by_http.yaml`](../templates/applications/gitlab_by_http.yaml) |
| 31 | **GLPI by HTTP** (`GLPI by HTTP`) | `applications` | `102 / 42 / 0 / 2` | `3 / 20` | [`glpi_by_http.yaml`](../templates/applications/glpi_by_http.yaml) |
| 32 | **Hadoop by HTTP** (`Hadoop by HTTP`) | `applications` | `36 / 14 / 2 / 2` | `4 / 7` | [`hadoop_by_http.yaml`](../templates/applications/hadoop_by_http.yaml) |
| 33 | **HAProxy by HTTP** (`HAProxy by HTTP`) | `applications` | `7 / 4 / 0 / 3` | `2 / 18` | [`haproxy_by_http.yaml`](../templates/applications/haproxy_by_http.yaml) |
| 34 | **HAProxy by Zabbix agent** (`HAProxy by Zabbix agent`) | `applications` | `7 / 4 / 0 / 3` | `2 / 16` | [`haproxy_by_zabbix_agent.yaml`](../templates/applications/haproxy_by_zabbix_agent.yaml) |
| 35 | **HashiCorp Consul Cluster by HTTP** (`HashiCorp Consul Cluster by HTTP`) | `applications` | `10 / 3 / 0 / 2` | `5 / 10` | [`hashicorp_consul_cluster_by_http.yaml`](../templates/applications/hashicorp_consul_cluster_by_http.yaml) |
| 36 | **HashiCorp Consul Node by HTTP** (`HashiCorp Consul Node by HTTP`) | `applications` | `52 / 5 / 4 / 4` | `4 / 10` | [`hashicorp_consul_node_by_http.yaml`](../templates/applications/hashicorp_consul_node_by_http.yaml) |
| 37 | **HashiCorp Nomad by HTTP** (`HashiCorp Nomad by HTTP`) | `applications` | `7 / 2 / 0 / 2` | `5 / 16` | [`hashicorp_nomad_by_http.yaml`](../templates/applications/hashicorp_nomad_by_http.yaml) |
| 38 | **HashiCorp Nomad Client by HTTP** (`HashiCorp Nomad Client by HTTP`) | `applications` | `35 / 10 / 3 / 3` | `5 / 27` | [`hashicorp_nomad_client_by_http.yaml`](../templates/applications/hashicorp_nomad_client_by_http.yaml) |
| 39 | **HashiCorp Nomad Server by HTTP** (`HashiCorp Nomad Server by HTTP`) | `applications` | `128 / 11 / 4 / 0` | `5 / 11` | [`hashicorp_nomad_server_by_http.yaml`](../templates/applications/hashicorp_nomad_server_by_http.yaml) |
| 40 | **HashiCorp Vault by HTTP** (`HashiCorp Vault by HTTP`) | `applications` | `86 / 9 / 8 / 5` | `3 / 13` | [`hashicorp_vault_by_http.yaml`](../templates/applications/hashicorp_vault_by_http.yaml) |
| 41 | **IIS by Zabbix agent** (`IIS by Zabbix agent`) | `applications` | `37 / 4 / 3 / 1` | `3 / 7` | [`iis_by_zabbix_agent.yaml`](../templates/applications/iis_by_zabbix_agent.yaml) |
| 42 | **IIS by Zabbix agent active** (`IIS by Zabbix agent active`) | `applications` | `38 / 5 / 3 / 1` | `3 / 8` | [`iis_by_zabbix_agent_active.yaml`](../templates/applications/iis_by_zabbix_agent_active.yaml) |
| 43 | **InfluxDB by HTTP** (`InfluxDB by HTTP`) | `applications` | `18 / 4 / 1 / 1` | `3 / 6` | [`influxdb_by_http.yaml`](../templates/applications/influxdb_by_http.yaml) |
| 44 | **Jenkins by HTTP** (`Jenkins by HTTP`) | `applications` | `77 / 9 / 2 / 2` | `5 / 7` | [`jenkins_by_http.yaml`](../templates/applications/jenkins_by_http.yaml) |
| 45 | **Jira Data Center by JMX** (`Jira Data Center by JMX`) | `applications` | `29 / 8 / 0 / 5` | `4 / 17` | [`jira_data_center_by_jmx.yaml`](../templates/applications/jira_data_center_by_jmx.yaml) |
| 46 | **Kubernetes API server by HTTP** (`Kubernetes API server by HTTP`) | `applications` | `23 / 2 / 1 / 9` | `8 / 4` | [`kubernetes_api_server_by_http.yaml`](../templates/applications/kubernetes_api_server_by_http.yaml) |
| 47 | **Kubernetes Cluster by HTTP** (`Kubernetes Cluster by HTTP`) | `applications` | `36 / 11 / 0 / 5` | `8 / 20` | [`kubernetes_cluster_by_http.yaml`](../templates/applications/kubernetes_cluster_by_http.yaml) |
| 48 | **Kubernetes cluster state by HTTP** (`Kubernetes cluster state by HTTP`) | `applications` | `14 / 0 / 0 / 23` | `8 / 29` | [`kubernetes_cluster_state_by_http.yaml`](../templates/applications/kubernetes_cluster_state_by_http.yaml) |
| 49 | **Kubernetes Controller manager by HTTP** (`Kubernetes Controller manager by HTTP`) | `applications` | `13 / 1 / 2 / 1` | `8 / 3` | [`kubernetes_controller_manager_by_http.yaml`](../templates/applications/kubernetes_controller_manager_by_http.yaml) |
| 50 | **Kubernetes Kubelet by HTTP** (`Kubernetes Kubelet by HTTP`) | `applications` | `13 / 0 / 0 / 4` | `8 / 5` | [`kubernetes_kubelet_by_http.yaml`](../templates/applications/kubernetes_kubelet_by_http.yaml) |
| 51 | **Kubernetes Node by HTTP** (`Kubernetes Node by HTTP`) | `applications` | `22 / 8 / 0 / 3` | `8 / 24` | [`kubernetes_node_by_http.yaml`](../templates/applications/kubernetes_node_by_http.yaml) |
| 52 | **Kubernetes nodes by HTTP** (`Kubernetes nodes by HTTP`) | `applications` | `2 / 1 / 0 / 2` | `8 / 15` | [`kubernetes_nodes_by_http.yaml`](../templates/applications/kubernetes_nodes_by_http.yaml) |
| 53 | **Kubernetes Scheduler by HTTP** (`Kubernetes Scheduler by HTTP`) | `applications` | `15 / 3 / 3 / 3` | `8 / 5` | [`kubernetes_scheduler_by_http.yaml`](../templates/applications/kubernetes_scheduler_by_http.yaml) |
| 54 | **Mantis BT by HTTP** (`Mantis BT by HTTP`) | `applications` | `1 / 0 / 0 / 1` | `4 / 5` | [`mantis_bt_by_http.yaml`](../templates/applications/mantis_bt_by_http.yaml) |
| 55 | **Memcached by Zabbix agent 2** (`Memcached by Zabbix agent 2`) | `applications` | `26 / 8 / 6 / 0` | `3 / 5` | [`memcached_by_zabbix_agent_2.yaml`](../templates/applications/memcached_by_zabbix_agent_2.yaml) |
| 56 | **Microsoft 365 reports by HTTP** (`Microsoft 365 reports by HTTP`) | `applications` | `194 / 7 / 24 / 2` | `7 / 11` | [`microsoft_365_reports_by_http.yaml`](../templates/applications/microsoft_365_reports_by_http.yaml) |
| 57 | **Microsoft Exchange Server 2016 by Zabbix agent** (`Microsoft Exchange Server 2016 by Zabbix agent`) | `applications` | `9 / 0 / 1 / 3` | `4 / 18` | [`microsoft_exchange_server_2016_by_zabbix_agent.yaml`](../templates/applications/microsoft_exchange_server_2016_by_zabbix_agent.yaml) |
| 58 | **Microsoft Exchange Server 2016 by Zabbix agent active** (`Microsoft Exchange Server 2016 by Zabbix agent active`) | `applications` | `10 / 1 / 1 / 3` | `4 / 19` | [`microsoft_exchange_server_2016_by_zabbix_agent_active.yaml`](../templates/applications/microsoft_exchange_server_2016_by_zabbix_agent_active.yaml) |
| 59 | **Microsoft Hyper-V Failover Cluster by SSH** (`Microsoft Hyper-V Failover Cluster by SSH`) | `applications` | `5 / 3 / 0 / 5` | `2 / 32` | [`microsoft_hyper-v_failover_cluster_by_ssh.yaml`](../templates/applications/microsoft_hyper-v_failover_cluster_by_ssh.yaml) |
| 60 | **Microsoft Hyper-V Standalone by SSH** (`Microsoft Hyper-V Standalone by SSH`) | `applications` | `3 / 1 / 0 / 1` | `2 / 10` | [`microsoft_hyper-v_standalone_by_ssh.yaml`](../templates/applications/microsoft_hyper-v_standalone_by_ssh.yaml) |
| 61 | **Microsoft SharePoint by HTTP** (`Microsoft SharePoint by HTTP`) | `applications` | `4 / 3 / 0 / 1` | `5 / 14` | [`microsoft_sharepoint_by_http.yaml`](../templates/applications/microsoft_sharepoint_by_http.yaml) |
| 62 | **Nextcloud by HTTP** (`Nextcloud by HTTP`) | `applications` | `32 / 12 / 4 / 1` | `3 / 14` | [`nextcloud_by_http.yaml`](../templates/applications/nextcloud_by_http.yaml) |
| 63 | **Nginx by HTTP** (`Nginx by HTTP`) | `applications` | `13 / 5 / 3 / 0` | `3 / 6` | [`nginx_by_http.yaml`](../templates/applications/nginx_by_http.yaml) |
| 64 | **Nginx by Zabbix agent** (`Nginx by Zabbix agent`) | `applications` | `14 / 1 / 3 / 1` | `3 / 7` | [`nginx_by_zabbix_agent.yaml`](../templates/applications/nginx_by_zabbix_agent.yaml) |
| 65 | **Nginx by Zabbix agent active** (`Nginx by Zabbix agent active`) | `applications` | `14 / 1 / 3 / 1` | `3 / 7` | [`nginx_by_zabbix_agent_active.yaml`](../templates/applications/nginx_by_zabbix_agent_active.yaml) |
| 66 | **NGINX Plus by HTTP** (`NGINX Plus by HTTP`) | `applications` | `24 / 5 / 4 / 8` | `3 / 16` | [`nginx_plus_by_http.yaml`](../templates/applications/nginx_plus_by_http.yaml) |
| 67 | **Nutanix Cluster Prism Element by HTTP** (`Nutanix Cluster Prism Element by HTTP`) | `applications` | `98 / 3 / 21 / 1` | `8 / 12` | [`nutanix_cluster_prism_element_by_http.yaml`](../templates/applications/nutanix_cluster_prism_element_by_http.yaml) |
| 68 | **Nutanix Host Prism Element by HTTP** (`Nutanix Host Prism Element by HTTP`) | `applications` | `112 / 4 / 21 / 2` | `5 / 12` | [`nutanix_host_prism_element_by_http.yaml`](../templates/applications/nutanix_host_prism_element_by_http.yaml) |
| 69 | **Nutanix Prism Element by HTTP** (`Nutanix Prism Element by HTTP`) | `applications` | `6 / 3 / 0 / 3` | `4 / 12` | [`nutanix_prism_element_by_http.yaml`](../templates/applications/nutanix_prism_element_by_http.yaml) |
| 70 | **Nvidia by Zabbix agent 2** (`Nvidia by Zabbix agent 2`) | `applications` | `4 / 3 / 0 / 1` | `2 / 18` | [`nvidia_by_zabbix_agent_2.yaml`](../templates/applications/nvidia_by_zabbix_agent_2.yaml) |
| 71 | **Nvidia by Zabbix agent 2 active** (`Nvidia by Zabbix agent 2 active`) | `applications` | `4 / 3 / 0 / 1` | `2 / 18` | [`nvidia_by_zabbix_agent_2_active.yaml`](../templates/applications/nvidia_by_zabbix_agent_2_active.yaml) |
| 72 | **OpenAI Platform by HTTP** (`OpenAI Platform by HTTP`) | `applications` | `9 / 4 / 1 / 1` | `3 / 11` | [`openai_platform_by_http.yaml`](../templates/applications/openai_platform_by_http.yaml) |
| 73 | **OpenRouter traces by OTLP** (`OpenRouter traces by OTLP`) | `applications` | `14 / 4 / 0 / 0` | `3 / 6` | [`openrouter_traces_by_otlp.yaml`](../templates/applications/openrouter_traces_by_otlp.yaml) |
| 74 | **OpenWeatherMap by HTTP** (`OpenWeatherMap by HTTP`) | `applications` | `2 / 1 / 0 / 1` | `3 / 8` | [`openweathermap_by_http.yaml`](../templates/applications/openweathermap_by_http.yaml) |
| 75 | **OPNsense by SNMP** (`OPNsense by SNMP`) | `applications` | `22 / 7 / 1 / 1` | `4 / 17` | [`opnsense_by_snmp.yaml`](../templates/applications/opnsense_by_snmp.yaml) |
| 76 | **OS processes by Zabbix agent** (`OS processes by Zabbix agent`) | `applications` | `1 / 0 / 0 / 1` | `2 / 2` | [`os_processes_by_zabbix_agent.yaml`](../templates/applications/os_processes_by_zabbix_agent.yaml) |
| 77 | **PFSense by SNMP** (`PFSense by SNMP`) | `applications` | `22 / 7 / 1 / 1` | `4 / 17` | [`pfsense_by_snmp.yaml`](../templates/applications/pfsense_by_snmp.yaml) |
| 78 | **PHP-FPM by HTTP** (`PHP-FPM by HTTP`) | `applications` | `19 / 7 / 2 / 0` | `2 / 7` | [`php-fpm_by_http.yaml`](../templates/applications/php-fpm_by_http.yaml) |
| 79 | **PHP-FPM by Zabbix agent** (`PHP-FPM by Zabbix agent`) | `applications` | `20 / 5 / 2 / 1` | `2 / 8` | [`php-fpm_by_zabbix_agent.yaml`](../templates/applications/php-fpm_by_zabbix_agent.yaml) |
| 80 | **PHP-FPM by Zabbix agent active** (`PHP-FPM by Zabbix agent active`) | `applications` | `20 / 5 / 2 / 1` | `2 / 8` | [`php-fpm_by_zabbix_agent_active.yaml`](../templates/applications/php-fpm_by_zabbix_agent_active.yaml) |
| 81 | **Podman by HTTP** (`Podman by HTTP`) | `applications` | `21 / 4 / 0 / 2` | `3 / 17` | [`podman_by_http.yaml`](../templates/applications/podman_by_http.yaml) |
| 82 | **Podman by Zabbix agent** (`Podman by Zabbix agent`) | `applications` | `25 / 4 / 0 / 2` | `3 / 16` | [`podman_by_zabbix_agent.yaml`](../templates/applications/podman_by_zabbix_agent.yaml) |
| 83 | **Podman by Zabbix agent active** (`Podman by Zabbix agent active`) | `applications` | `25 / 4 / 0 / 2` | `3 / 16` | [`podman_by_zabbix_agent_active.yaml`](../templates/applications/podman_by_zabbix_agent_active.yaml) |
| 84 | **Proxmox VE by HTTP** (`Proxmox VE by HTTP`) | `applications` | `19 / 2 / 0 / 5` | `3 / 47` | [`proxmox_ve_by_http.yaml`](../templates/applications/proxmox_ve_by_http.yaml) |
| 85 | **Proxmox VE by OTLP** (`Proxmox VE by OTLP`) | `applications` | `28 / 9 / 7 / 0` | `2 / 10` | [`proxmox_ve_by_otlp.yaml`](../templates/applications/proxmox_ve_by_otlp.yaml) |
| 86 | **RabbitMQ cluster by HTTP** (`RabbitMQ cluster by HTTP`) | `applications` | `26 / 1 / 5 / 2` | `3 / 7` | [`rabbitmq_cluster_by_http.yaml`](../templates/applications/rabbitmq_cluster_by_http.yaml) |
| 87 | **RabbitMQ cluster by Zabbix agent** (`RabbitMQ cluster by Zabbix agent`) | `applications` | `26 / 1 / 5 / 2` | `3 / 7` | [`rabbitmq_cluster_by_zabbix_agent.yaml`](../templates/applications/rabbitmq_cluster_by_zabbix_agent.yaml) |
| 88 | **RabbitMQ node by HTTP** (`RabbitMQ node by HTTP`) | `applications` | `20 / 9 / 6 / 3` | `3 / 11` | [`rabbitmq_node_by_http.yaml`](../templates/applications/rabbitmq_node_by_http.yaml) |
| 89 | **RabbitMQ node by Zabbix agent** (`RabbitMQ node by Zabbix agent`) | `applications` | `21 / 5 / 6 / 4` | `3 / 13` | [`rabbitmq_node_by_zabbix_agent.yaml`](../templates/applications/rabbitmq_node_by_zabbix_agent.yaml) |
| 90 | **Remote Zabbix proxy health** (`Remote Zabbix proxy health`) | `applications` | `55 / 38 / 0 / 0` | `5 / 5` | [`remote_zabbix_proxy_health.yaml`](../templates/applications/remote_zabbix_proxy_health.yaml) |
| 91 | **Remote Zabbix server health** (`Remote Zabbix server health`) | `applications` | `78 / 55 / 0 / 2` | `5 / 7` | [`remote_zabbix_server_health.yaml`](../templates/applications/remote_zabbix_server_health.yaml) |
| 92 | **Squid by SNMP** (`Squid by SNMP`) | `applications` | `54 / 7 / 8 / 0` | `2 / 6` | [`squid_by_snmp.yaml`](../templates/applications/squid_by_snmp.yaml) |
| 93 | **Systemd by Zabbix agent 2** (`Systemd by Zabbix agent 2`) | `applications` | `0 / 0 / 0 / 2` | `3 / 14` | [`systemd_by_zabbix_agent_2.yaml`](../templates/applications/systemd_by_zabbix_agent_2.yaml) |
| 94 | **Travis CI by HTTP** (`Travis CI by HTTP`) | `applications` | `9 / 2 / 0 / 1` | `5 / 3` | [`travis_ci_by_http.yaml`](../templates/applications/travis_ci_by_http.yaml) |
| 95 | **TrueNAS CORE by SNMP** (`TrueNAS CORE by SNMP`) | `applications` | `54 / 10 / 6 / 7` | `3 / 38` | [`truenas_core_by_snmp.yaml`](../templates/applications/truenas_core_by_snmp.yaml) |
| 96 | **Veeam Backup & Replication by HTTP** (`Veeam Backup and Replication by HTTP`) | `applications` | `7 / 5 / 0 / 7` | `3 / 44` | [`veeam_backup_replication_by_http.yaml`](../templates/applications/veeam_backup_replication_by_http.yaml) |
| 97 | **Veeam Backup Enterprise Manager by HTTP** (`Veeam Backup Enterprise Manager by HTTP`) | `applications` | `24 / 3 / 0 / 2` | `3 / 17` | [`veeam_backup_enterprise_manager_by_http.yaml`](../templates/applications/veeam_backup_enterprise_manager_by_http.yaml) |
| 98 | **VMware** (`VMware`) | `applications` | `7 / 2 / 0 / 5` | `3 / 11` | [`vmware.yaml`](../templates/applications/vmware.yaml) |
| 99 | **VMware FQDN** (`VMware FQDN`) | `applications` | `7 / 2 / 0 / 5` | `4 / 11` | [`vmware_fqdn.yaml`](../templates/applications/vmware_fqdn.yaml) |
| 100 | **VMware Guest** (`VMware Guest`) | `applications` | `36 / 5 / 0 / 3` | `4 / 7` | [`vmware_guest.yaml`](../templates/applications/vmware_guest.yaml) |
| 101 | **VMware Hypervisor** (`VMware Hypervisor`) | `applications` | `33 / 4 / 0 / 5` | `4 / 9` | [`vmware_hypervisor.yaml`](../templates/applications/vmware_hypervisor.yaml) |
| 102 | **Website by Browser** (`Website by Browser`) | `applications` | `27 / 3 / 2 / 0` | `3 / 9` | [`website_by_browser.yaml`](../templates/applications/website_by_browser.yaml) |
| 103 | **Website certificate by Zabbix agent 2** (`Website certificate by Zabbix agent 2`) | `applications` | `1 / 2 / 0 / 1` | `3 / 5` | [`website_certificate_by_zabbix_agent_2.yaml`](../templates/applications/website_certificate_by_zabbix_agent_2.yaml) |
| 104 | **Website certificate by Zabbix agent 2 active** (`Website certificate by Zabbix agent 2 active`) | `applications` | `1 / 2 / 0 / 1` | `3 / 5` | [`website_certificate_by_zabbix_agent_2_active.yaml`](../templates/applications/website_certificate_by_zabbix_agent_2_active.yaml) |
| 105 | **WildFly Domain by JMX** (`WildFly Domain by JMX`) | `applications` | `5 / 2 / 0 / 2` | `2 / 7` | [`wildfly_domain_by_jmx.yaml`](../templates/applications/wildfly_domain_by_jmx.yaml) |
| 106 | **WildFly Server by JMX** (`WildFly Server by JMX`) | `applications` | `17 / 5 / 1 / 4` | `2 / 7` | [`wildfly_server_by_jmx.yaml`](../templates/applications/wildfly_server_by_jmx.yaml) |
| 107 | **Zabbix agent** (`Zabbix agent`) | `applications` | `4 / 1 / 0 / 0` | `4 / 1` | [`zabbix_agent.yaml`](../templates/applications/zabbix_agent.yaml) |
| 108 | **Zabbix agent active** (`Zabbix agent active`) | `applications` | `4 / 2 / 0 / 0` | `4 / 2` | [`zabbix_agent_active.yaml`](../templates/applications/zabbix_agent_active.yaml) |
| 109 | **Zabbix proxy health** (`Zabbix proxy health`) | `applications` | `56 / 37 / 0 / 0` | `5 / 2` | [`zabbix_proxy_health.yaml`](../templates/applications/zabbix_proxy_health.yaml) |
| 110 | **Zabbix proxy health by Zabbix agent** (`Zabbix proxy health by Zabbix agent`) | `applications` | `55 / 38 / 0 / 0` | `5 / 5` | [`zabbix_proxy_health_by_zabbix_agent.yaml`](../templates/applications/zabbix_proxy_health_by_zabbix_agent.yaml) |
| 111 | **Zabbix proxy health by Zabbix agent active** (`Zabbix proxy health by Zabbix agent active`) | `applications` | `55 / 38 / 0 / 0` | `5 / 5` | [`zabbix_proxy_health_by_zabbix_agent_active.yaml`](../templates/applications/zabbix_proxy_health_by_zabbix_agent_active.yaml) |
| 112 | **Zabbix server health** (`Zabbix server health`) | `applications` | `80 / 54 / 0 / 3` | `5 / 7` | [`zabbix_server_health.yaml`](../templates/applications/zabbix_server_health.yaml) |
| 113 | **Zabbix server health by Zabbix agent** (`Zabbix server health by Zabbix agent`) | `applications` | `78 / 55 / 0 / 2` | `5 / 7` | [`zabbix_server_health_by_zabbix_agent.yaml`](../templates/applications/zabbix_server_health_by_zabbix_agent.yaml) |
| 114 | **Zabbix server health by Zabbix agent active** (`Zabbix server health by Zabbix agent active`) | `applications` | `78 / 55 / 0 / 2` | `5 / 7` | [`zabbix_server_health_by_zabbix_agent_active.yaml`](../templates/applications/zabbix_server_health_by_zabbix_agent_active.yaml) |
| 115 | **Zookeeper by HTTP** (`Zookeeper by HTTP`) | `applications` | `35 / 5 / 4 / 2` | `2 / 7` | [`zookeeper_by_http.yaml`](../templates/applications/zookeeper_by_http.yaml) |
| 116 | **AWS Backup Vault by HTTP** (`AWS Backup Vault by HTTP`) | `cloud` | `20 / 2 / 0 / 1` | `3 / 18` | [`aws_backup_vault_by_http.yaml`](../templates/cloud/aws_backup_vault_by_http.yaml) |
| 117 | **AWS by HTTP** (`AWS by HTTP`) | `cloud` | `2 / 0 / 0 / 7` | `8 / 43` | [`aws_by_http.yaml`](../templates/cloud/aws_by_http.yaml) |
| 118 | **AWS Cost Explorer by HTTP** (`AWS Cost Explorer by HTTP`) | `cloud` | `32 / 0 / 0 / 12` | `3 / 23` | [`aws_cost_explorer_by_http.yaml`](../templates/cloud/aws_cost_explorer_by_http.yaml) |
| 119 | **AWS EC2 by HTTP** (`AWS EC2 by HTTP`) | `cloud` | `29 / 10 / 4 / 2` | `4 / 22` | [`aws_ec2_by_http.yaml`](../templates/cloud/aws_ec2_by_http.yaml) |
| 120 | **AWS ECS Cluster by HTTP** (`AWS ECS Cluster by HTTP`) | `cloud` | `13 / 4 / 3 / 2` | `6 / 20` | [`aws_ecs_cluster_by_http.yaml`](../templates/cloud/aws_ecs_cluster_by_http.yaml) |
| 121 | **AWS ECS Serverless Cluster by HTTP** (`AWS ECS Serverless Cluster by HTTP`) | `cloud` | `15 / 4 / 4 / 2` | `6 / 20` | [`aws_ecs_serverless_cluster_by_http.yaml`](../templates/cloud/aws_ecs_serverless_cluster_by_http.yaml) |
| 122 | **AWS ELB Application Load Balancer by HTTP** (`AWS ELB Application Load Balancer by HTTP`) | `cloud` | `32 / 4 / 4 / 2` | `5 / 19` | [`aws_elb_application_load_balancer_by_http.yaml`](../templates/cloud/aws_elb_application_load_balancer_by_http.yaml) |
| 123 | **AWS ELB Network Load Balancer by HTTP** (`AWS ELB Network Load Balancer by HTTP`) | `cloud` | `36 / 2 / 15 / 2` | `5 / 18` | [`aws_elb_network_load_balancer_by_http.yaml`](../templates/cloud/aws_elb_network_load_balancer_by_http.yaml) |
| 124 | **AWS Lambda by HTTP** (`AWS Lambda by HTTP`) | `cloud` | `14 / 2 / 9 / 1` | `5 / 15` | [`aws_lambda_by_http.yaml`](../templates/cloud/aws_lambda_by_http.yaml) |
| 125 | **AWS RDS instance by HTTP** (`AWS RDS instance by HTTP`) | `cloud` | `50 / 10 / 7 / 4` | `5 / 23` | [`aws_rds_instance_by_http.yaml`](../templates/cloud/aws_rds_instance_by_http.yaml) |
| 126 | **AWS S3 bucket by HTTP** (`AWS S3 bucket by HTTP`) | `cloud` | `6 / 2 / 0 / 2` | `4 / 15` | [`aws_s3_bucket_by_http.yaml`](../templates/cloud/aws_s3_bucket_by_http.yaml) |
| 127 | **Azure Backup Jobs by HTTP** (`Azure Backup Jobs by HTTP`) | `cloud` | `14 / 7 / 0 / 1` | `3 / 15` | [`azure_backup_jobs_by_http.yaml`](../templates/cloud/azure_backup_jobs_by_http.yaml) |
| 128 | **Azure by HTTP** (`Azure by HTTP`) | `cloud` | `5 / 2 / 0 / 11` | `8 / 58` | [`azure_by_http.yaml`](../templates/cloud/azure_by_http.yaml) |
| 129 | **Azure Container Apps by HTTP** (`Azure Container Apps by HTTP`) | `cloud` | `23 / 17 / 0 / 1` | `3 / 20` | [`azure_container_apps_by_http.yaml`](../templates/cloud/azure_container_apps_by_http.yaml) |
| 130 | **Azure Cosmos DB for MongoDB by HTTP** (`Azure Cosmos DB for MongoDB by HTTP`) | `cloud` | `21 / 2 / 3 / 0` | `6 / 9` | [`azure_cosmos_db_for_mongodb_by_http.yaml`](../templates/cloud/azure_cosmos_db_for_mongodb_by_http.yaml) |
| 131 | **Azure Cost Management by HTTP** (`Azure Cost Management by HTTP`) | `cloud` | `35 / 2 / 0 / 15` | `3 / 25` | [`azure_cost_management_by_http.yaml`](../templates/cloud/azure_cost_management_by_http.yaml) |
| 132 | **Azure Microsoft SQL Database by HTTP** (`Azure Microsoft SQL Database by HTTP`) | `cloud` | `28 / 7 / 3 / 0` | `4 / 12` | [`azure_microsoft_sql_database_by_http.yaml`](../templates/cloud/azure_microsoft_sql_database_by_http.yaml) |
| 133 | **Azure Microsoft SQL DTU Database by HTTP** (`Azure Microsoft SQL DTU Database by HTTP`) | `cloud` | `27 / 8 / 3 / 0` | `4 / 12` | [`azure_microsoft_sql_dtu_database_by_http.yaml`](../templates/cloud/azure_microsoft_sql_dtu_database_by_http.yaml) |
| 134 | **Azure Microsoft SQL Serverless Database by HTTP** (`Azure Microsoft SQL Serverless Database by HTTP`) | `cloud` | `27 / 7 / 3 / 0` | `4 / 12` | [`azure_microsoft_sql_serverless_database_by_http.yaml`](../templates/cloud/azure_microsoft_sql_serverless_database_by_http.yaml) |
| 135 | **Azure MySQL Flexible Server by HTTP** (`Azure MySQL Flexible Server by HTTP`) | `cloud` | `20 / 8 / 3 / 0` | `4 / 12` | [`azure_mysql_flexible_server_by_http.yaml`](../templates/cloud/azure_mysql_flexible_server_by_http.yaml) |
| 136 | **Azure MySQL Single Server by HTTP** (`Azure MySQL Single Server by HTTP`) | `cloud` | `19 / 9 / 4 / 0` | `4 / 13` | [`azure_mysql_single_server_by_http.yaml`](../templates/cloud/azure_mysql_single_server_by_http.yaml) |
| 137 | **Azure PostgreSQL Flexible Server by HTTP** (`Azure PostgreSQL Flexible Server by HTTP`) | `cloud` | `25 / 8 / 3 / 0` | `4 / 12` | [`azure_postgresql_flexible_server_by_http.yaml`](../templates/cloud/azure_postgresql_flexible_server_by_http.yaml) |
| 138 | **Azure PostgreSQL Single Server by HTTP** (`Azure PostgreSQL Single Server by HTTP`) | `cloud` | `20 / 8 / 4 / 0` | `4 / 12` | [`azure_postgresql_single_server_by_http.yaml`](../templates/cloud/azure_postgresql_single_server_by_http.yaml) |
| 139 | **Azure Sentinel by HTTP** (`Azure Sentinel by HTTP`) | `cloud` | `36 / 16 / 0 / 0` | `4 / 15` | [`azure_sentinel_by_http.yaml`](../templates/cloud/azure_sentinel_by_http.yaml) |
| 140 | **Azure SQL Managed Instance by HTTP** (`Azure SQL Managed Instance by HTTP`) | `cloud` | `15 / 11 / 6 / 0` | `3 / 12` | [`azure_sql_managed_instance_by_http.yaml`](../templates/cloud/azure_sql_managed_instance_by_http.yaml) |
| 141 | **Azure Virtual Machine by HTTP** (`Azure Virtual Machine by HTTP`) | `cloud` | `61 / 5 / 11 / 0` | `3 / 9` | [`azure_virtual_machine_by_http.yaml`](../templates/cloud/azure_virtual_machine_by_http.yaml) |
| 142 | **Azure VM Scale Set by HTTP** (`Azure VM Scale Set by HTTP`) | `cloud` | `54 / 6 / 12 / 0` | `4 / 10` | [`azure_vm_scale_set_by_http.yaml`](../templates/cloud/azure_vm_scale_set_by_http.yaml) |
| 143 | **GCP Application Load Balancer by HTTP** (`GCP Application Load Balancer by HTTP`) | `cloud` | `7 / 5 / 0 / 1` | `5 / 12` | [`gcp_application_load_balancer_by_http.yaml`](../templates/cloud/gcp_application_load_balancer_by_http.yaml) |
| 144 | **GCP by HTTP** (`GCP by HTTP`) | `cloud` | `19 / 1 / 0 / 8` | `9 / 49` | [`gcp_by_http.yaml`](../templates/cloud/gcp_by_http.yaml) |
| 145 | **GCP Cloud Run Service by HTTP** (`GCP Cloud Run Service by HTTP`) | `cloud` | `28 / 6 / 0 / 0` | `6 / 9` | [`gcp_cloud_run_service_by_http.yaml`](../templates/cloud/gcp_cloud_run_service_by_http.yaml) |
| 146 | **GCP Cloud SQL MSSQL by HTTP** (`GCP Cloud SQL MSSQL by HTTP`) | `cloud` | `42 / 11 / 7 / 3` | `6 / 14` | [`gcp_cloud_sql_mssql_by_http.yaml`](../templates/cloud/gcp_cloud_sql_mssql_by_http.yaml) |
| 147 | **GCP Cloud SQL MSSQL Replica by HTTP** (`GCP Cloud SQL MSSQL Replica by HTTP`) | `cloud` | `7 / 0 / 1 / 0` | `7 / 4` | [`gcp_cloud_sql_mssql_replica_by_http.yaml`](../templates/cloud/gcp_cloud_sql_mssql_replica_by_http.yaml) |
| 148 | **GCP Cloud SQL MySQL by HTTP** (`GCP Cloud SQL MySQL by HTTP`) | `cloud` | `31 / 11 / 6 / 0` | `6 / 8` | [`gcp_cloud_sql_mysql_by_http.yaml`](../templates/cloud/gcp_cloud_sql_mysql_by_http.yaml) |
| 149 | **GCP Cloud SQL MySQL Replica by HTTP** (`GCP Cloud SQL MySQL Replica by HTTP`) | `cloud` | `8 / 0 / 1 / 0` | `7 / 4` | [`gcp_cloud_sql_mysql_replica_by_http.yaml`](../templates/cloud/gcp_cloud_sql_mysql_replica_by_http.yaml) |
| 150 | **GCP Cloud SQL PostgreSQL by HTTP** (`GCP Cloud SQL PostgreSQL by HTTP`) | `cloud` | `27 / 11 / 6 / 1` | `6 / 10` | [`gcp_cloud_sql_postgresql_by_http.yaml`](../templates/cloud/gcp_cloud_sql_postgresql_by_http.yaml) |
| 151 | **GCP Cloud SQL PostgreSQL Replica by HTTP** (`GCP Cloud SQL PostgreSQL Replica by HTTP`) | `cloud` | `10 / 0 / 2 / 0` | `7 / 4` | [`gcp_cloud_sql_postgresql_replica_by_http.yaml`](../templates/cloud/gcp_cloud_sql_postgresql_replica_by_http.yaml) |
| 152 | **GCP Cloud Storage Bucket by HTTP** (`GCP Cloud Storage Bucket by HTTP`) | `cloud` | `13 / 10 / 0 / 0` | `5 / 10` | [`gcp_cloud_storage_bucket_by_http.yaml`](../templates/cloud/gcp_cloud_storage_bucket_by_http.yaml) |
| 153 | **GCP Compute Engine Instance by HTTP** (`GCP Compute Engine Instance by HTTP`) | `cloud` | `31 / 6 / 4 / 1` | `7 / 12` | [`gcp_compute_engine_instance_by_http.yaml`](../templates/cloud/gcp_compute_engine_instance_by_http.yaml) |
| 154 | **GCP Cost Monitoring by HTTP** (`GCP Cost Monitoring by HTTP`) | `cloud` | `19 / 9 / 0 / 6` | `5 / 22` | [`gcp_cost_monitoring_by_http.yaml`](../templates/cloud/gcp_cost_monitoring_by_http.yaml) |
| 155 | **OpenStack by HTTP** (`OpenStack by HTTP`) | `cloud` | `1 / 0 / 0 / 1` | `8 / 6` | [`openstack_by_http.yaml`](../templates/cloud/openstack_by_http.yaml) |
| 156 | **OpenStack Nova by HTTP** (`OpenStack Nova by HTTP`) | `cloud` | `15 / 6 / 3 / 5` | `7 / 31` | [`openstack_nova_by_http.yaml`](../templates/cloud/openstack_nova_by_http.yaml) |
| 157 | **Oracle Cloud Autonomous Database by HTTP** (`Oracle Cloud Autonomous Database by HTTP`) | `cloud` | `40 / 10 / 22 / 0` | `7 / 8` | [`oracle_cloud_autonomous_database_by_http.yaml`](../templates/cloud/oracle_cloud_autonomous_database_by_http.yaml) |
| 158 | **Oracle Cloud Block Volume by HTTP** (`Oracle Cloud Block Volume by HTTP`) | `cloud` | `10 / 2 / 3 / 0` | `7 / 4` | [`oracle_cloud_block_volume_by_http.yaml`](../templates/cloud/oracle_cloud_block_volume_by_http.yaml) |
| 159 | **Oracle Cloud Boot Volume by HTTP** (`Oracle Cloud Boot Volume by HTTP`) | `cloud` | `10 / 2 / 3 / 0` | `7 / 4` | [`oracle_cloud_boot_volume_by_http.yaml`](../templates/cloud/oracle_cloud_boot_volume_by_http.yaml) |
| 160 | **Oracle Cloud by HTTP** (`Oracle Cloud by HTTP`) | `cloud` | `2 / 0 / 0 / 7` | `7 / 46` | [`oracle_cloud_by_http.yaml`](../templates/cloud/oracle_cloud_by_http.yaml) |
| 161 | **Oracle Cloud Compute by HTTP** (`Oracle Cloud Compute by HTTP`) | `cloud` | `14 / 6 / 9 / 1` | `7 / 14` | [`oracle_cloud_compute_by_http.yaml`](../templates/cloud/oracle_cloud_compute_by_http.yaml) |
| 162 | **Oracle Cloud Costs by HTTP** (`Oracle Cloud Costs by HTTP`) | `cloud` | `20 / 4 / 0 / 5` | `4 / 29` | [`oracle_cloud_costs_by_http.yaml`](../templates/cloud/oracle_cloud_costs_by_http.yaml) |
| 163 | **Oracle Cloud Load Balancer by HTTP** (`Oracle Cloud Load Balancer by HTTP`) | `cloud` | `25 / 2 / 0 / 2` | `5 / 16` | [`oracle_cloud_load_balancer_by_http.yaml`](../templates/cloud/oracle_cloud_load_balancer_by_http.yaml) |
| 164 | **Oracle Cloud Networking by HTTP** (`Oracle Cloud Networking by HTTP`) | `cloud` | `2 / 2 / 0 / 1` | `7 / 8` | [`oracle_cloud_networking_by_http.yaml`](../templates/cloud/oracle_cloud_networking_by_http.yaml) |
| 165 | **Oracle Cloud Object Storage by HTTP** (`Oracle Cloud Object Storage by HTTP`) | `cloud` | `12 / 1 / 6 / 0` | `7 / 4` | [`oracle_cloud_object_storage_by_http.yaml`](../templates/cloud/oracle_cloud_object_storage_by_http.yaml) |
| 166 | **Apache Cassandra by JMX** (`Apache Cassandra by JMX`) | `databases` | `67 / 6 / 7 / 1` | `3 / 6` | [`apache_cassandra_by_jmx.yaml`](../templates/databases/apache_cassandra_by_jmx.yaml) |
| 167 | **ClickHouse by HTTP** (`ClickHouse by HTTP`) | `databases` | `55 / 13 / 11 / 4` | `3 / 19` | [`clickhouse_by_http.yaml`](../templates/databases/clickhouse_by_http.yaml) |
| 168 | **CockroachDB by HTTP** (`CockroachDB by HTTP`) | `databases` | `56 / 12 / 11 / 1` | `3 / 10` | [`cockroachdb_by_http.yaml`](../templates/databases/cockroachdb_by_http.yaml) |
| 169 | **GridGain by JMX** (`GridGain by JMX`) | `databases` | `0 / 0 / 0 / 10` | `4 / 17` | [`gridgain_by_jmx.yaml`](../templates/databases/gridgain_by_jmx.yaml) |
| 170 | **Ignite by JMX** (`Ignite by JMX`) | `databases` | `0 / 0 / 0 / 10` | `3 / 17` | [`ignite_by_jmx.yaml`](../templates/databases/ignite_by_jmx.yaml) |
| 171 | **MariaDB by ODBC** (`MariaDB by ODBC`) | `databases` | `70 / 12 / 6 / 2` | `3 / 26` | [`mariadb_by_odbc.yaml`](../templates/databases/mariadb_by_odbc.yaml) |
| 172 | **MariaDB by Zabbix agent** (`MariaDB by Zabbix agent`) | `databases` | `69 / 12 / 6 / 2` | `3 / 24` | [`mariadb_by_zabbix_agent.yaml`](../templates/databases/mariadb_by_zabbix_agent.yaml) |
| 173 | **MariaDB by Zabbix agent active** (`MariaDB by Zabbix agent active`) | `databases` | `69 / 12 / 6 / 2` | `3 / 24` | [`mariadb_by_zabbix_agent_active.yaml`](../templates/databases/mariadb_by_zabbix_agent_active.yaml) |
| 174 | **MongoDB cluster by Zabbix agent 2** (`MongoDB cluster by Zabbix agent 2`) | `databases` | `34 / 7 / 5 / 4` | `3 / 10` | [`mongodb_cluster_by_zabbix_agent_2.yaml`](../templates/databases/mongodb_cluster_by_zabbix_agent_2.yaml) |
| 175 | **MongoDB node by Zabbix agent 2** (`MongoDB node by Zabbix agent 2`) | `databases` | `44 / 7 / 9 / 4` | `3 / 12` | [`mongodb_node_by_zabbix_agent_2.yaml`](../templates/databases/mongodb_node_by_zabbix_agent_2.yaml) |
| 176 | **MSSQL by ODBC** (`MSSQL by ODBC`) | `databases` | `90 / 24 / 17 / 9` | `3 / 41` | [`mssql_by_odbc.yaml`](../templates/databases/mssql_by_odbc.yaml) |
| 177 | **MSSQL by Zabbix agent 2** (`MSSQL by Zabbix agent 2`) | `databases` | `90 / 24 / 17 / 9` | `3 / 41` | [`mssql_by_zabbix_agent_2.yaml`](../templates/databases/mssql_by_zabbix_agent_2.yaml) |
| 178 | **MySQL by ODBC** (`MySQL by ODBC`) | `databases` | `58 / 12 / 6 / 2` | `3 / 26` | [`mysql_by_odbc.yaml`](../templates/databases/mysql_by_odbc.yaml) |
| 179 | **MySQL by Zabbix agent** (`MySQL by Zabbix agent`) | `databases` | `57 / 12 / 6 / 2` | `3 / 24` | [`mysql_by_zabbix_agent.yaml`](../templates/databases/mysql_by_zabbix_agent.yaml) |
| 180 | **MySQL by Zabbix agent 2** (`MySQL by Zabbix agent 2`) | `databases` | `48 / 11 / 6 / 3` | `3 / 13` | [`mysql_by_zabbix_agent_2.yaml`](../templates/databases/mysql_by_zabbix_agent_2.yaml) |
| 181 | **MySQL by Zabbix agent 2 active** (`MySQL by Zabbix agent 2 active`) | `databases` | `48 / 11 / 6 / 3` | `3 / 13` | [`mysql_by_zabbix_agent_2_active.yaml`](../templates/databases/mysql_by_zabbix_agent_2_active.yaml) |
| 182 | **MySQL by Zabbix agent active** (`MySQL by Zabbix agent active`) | `databases` | `57 / 12 / 6 / 2` | `3 / 24` | [`mysql_by_zabbix_agent_active.yaml`](../templates/databases/mysql_by_zabbix_agent_active.yaml) |
| 183 | **Oracle by ODBC** (`Oracle by ODBC`) | `databases` | `73 / 17 / 9 / 5` | `3 / 31` | [`oracle_by_odbc.yaml`](../templates/databases/oracle_by_odbc.yaml) |
| 184 | **Oracle by Zabbix agent 2** (`Oracle by Zabbix agent 2`) | `databases` | `72 / 16 / 9 / 5` | `3 / 29` | [`oracle_by_zabbix_agent_2.yaml`](../templates/databases/oracle_by_zabbix_agent_2.yaml) |
| 185 | **Percona by ODBC** (`Percona by ODBC`) | `databases` | `66 / 14 / 6 / 3` | `3 / 32` | [`percona_by_odbc.yaml`](../templates/databases/percona_by_odbc.yaml) |
| 186 | **Percona by Zabbix agent** (`Percona by Zabbix agent`) | `databases` | `65 / 14 / 6 / 3` | `3 / 30` | [`percona_by_zabbix_agent.yaml`](../templates/databases/percona_by_zabbix_agent.yaml) |
| 187 | **Percona by Zabbix agent active** (`Percona by Zabbix agent active`) | `databases` | `65 / 14 / 6 / 3` | `3 / 30` | [`percona_by_zabbix_agent_active.yaml`](../templates/databases/percona_by_zabbix_agent_active.yaml) |
| 188 | **PostgreSQL by ODBC** (`PostgreSQL by ODBC`) | `databases` | `76 / 32 / 0 / 18` | `3 / 68` | [`postgresql_by_odbc.yaml`](../templates/databases/postgresql_by_odbc.yaml) |
| 189 | **PostgreSQL by Zabbix agent** (`PostgreSQL by Zabbix agent`) | `databases` | `46 / 12 / 8 / 8` | `3 / 29` | [`postgresql_by_zabbix_agent.yaml`](../templates/databases/postgresql_by_zabbix_agent.yaml) |
| 190 | **PostgreSQL by Zabbix agent 2** (`PostgreSQL by Zabbix agent 2`) | `databases` | `65 / 6 / 0 / 2` | `3 / 11` | [`postgresql_by_zabbix_agent_2.yaml`](../templates/databases/postgresql_by_zabbix_agent_2.yaml) |
| 191 | **PostgreSQL by Zabbix agent 2 active** (`PostgreSQL by Zabbix agent 2 active`) | `databases` | `65 / 6 / 0 / 2` | `3 / 11` | [`postgresql_by_zabbix_agent_2_active.yaml`](../templates/databases/postgresql_by_zabbix_agent_2_active.yaml) |
| 192 | **PostgreSQL by Zabbix agent active** (`PostgreSQL by Zabbix agent active`) | `databases` | `46 / 12 / 8 / 8` | `3 / 29` | [`postgresql_by_zabbix_agent_active.yaml`](../templates/databases/postgresql_by_zabbix_agent_active.yaml) |
| 193 | **Redis by Zabbix agent 2** (`Redis by Zabbix agent 2`) | `databases` | `72 / 12 / 12 / 7` | `3 / 19` | [`redis_by_zabbix_agent_2.yaml`](../templates/databases/redis_by_zabbix_agent_2.yaml) |
| 194 | **TiDB by HTTP** (`TiDB by HTTP`) | `databases` | `35 / 12 / 3 / 6` | `3 / 11` | [`tidb_by_http.yaml`](../templates/databases/tidb_by_http.yaml) |
| 195 | **TiDB PD by HTTP** (`TiDB PD by HTTP`) | `databases` | `12 / 3 / 0 / 6` | `4 / 4` | [`tidb_pd_by_http.yaml`](../templates/databases/tidb_pd_by_http.yaml) |
| 196 | **TiDB TiKV by HTTP** (`TiDB TiKV by HTTP`) | `databases` | `35 / 4 / 2 / 4` | `4 / 6` | [`tidb_tikv_by_http.yaml`](../templates/databases/tidb_tikv_by_http.yaml) |
| 197 | **YugabyteDB by HTTP** (`YugabyteDB by HTTP`) | `databases` | `2 / 1 / 0 / 1` | `4 / 5` | [`yugabytedb_by_http.yaml`](../templates/databases/yugabytedb_by_http.yaml) |
| 198 | **YugabyteDB Cluster by HTTP** (`YugabyteDB Cluster by HTTP`) | `databases` | `62 / 13 / 16 / 2` | `4 / 14` | [`yugabytedb_cluster_by_http.yaml`](../templates/databases/yugabytedb_cluster_by_http.yaml) |
| 199 | **Alcatel Timetra TiMOS by SNMP** (`Alcatel Timetra TiMOS by SNMP`) | `network-devices` | `19 / 9 / 3 / 6` | `3 / 26` | [`alcatel_timetra_timos_by_snmp.yaml`](../templates/network-devices/alcatel_timetra_timos_by_snmp.yaml) |
| 200 | **Arista by SNMP** (`Arista by SNMP`) | `network-devices` | `14 / 7 / 1 / 9` | `2 / 35` | [`arista_by_snmp.yaml`](../templates/network-devices/arista_by_snmp.yaml) |
| 201 | **Aruba CX 8300s by SNMP** (`Aruba CX 8300s by SNMP`) | `network-devices` | `20 / 6 / 0 / 8` | `3 / 22` | [`aruba_cx_8300s_by_snmp.yaml`](../templates/network-devices/aruba_cx_8300s_by_snmp.yaml) |
| 202 | **Brocade FC by SNMP** (`Brocade FC by SNMP`) | `network-devices` | `17 / 12 / 2 / 4` | `3 / 32` | [`brocade_fc_by_snmp.yaml`](../templates/network-devices/brocade_fc_by_snmp.yaml) |
| 203 | **Brocade_Foundry Nonstackable by SNMP** (`Brocade_Foundry Nonstackable by SNMP`) | `network-devices` | `16 / 10 / 2 / 5` | `3 / 28` | [`brocade_foundry_nonstackable_by_snmp.yaml`](../templates/network-devices/brocade_foundry_nonstackable_by_snmp.yaml) |
| 204 | **Brocade_Foundry Stackable by SNMP** (`Brocade_Foundry Stackable by SNMP`) | `network-devices` | `15 / 9 / 2 / 6` | `3 / 28` | [`brocade_foundry_stackable_by_snmp.yaml`](../templates/network-devices/brocade_foundry_stackable_by_snmp.yaml) |
| 205 | **Check Point Next Generation Firewall by SNMP** (`Check Point Next Generation Firewall by SNMP`) | `network-devices` | `42 / 10 / 7 / 10` | `6 / 43` | [`check_point_next_generation_firewall_by_snmp.yaml`](../templates/network-devices/check_point_next_generation_firewall_by_snmp.yaml) |
| 206 | **Ciena 3906 by SNMP** (`Ciena 3906 by SNMP`) | `network-devices` | `31 / 11 / 2 / 4` | `3 / 22` | [`ciena_3906_by_snmp.yaml`](../templates/network-devices/ciena_3906_by_snmp.yaml) |
| 207 | **Cisco ASAv by SNMP** (`Cisco ASAv by SNMP`) | `network-devices` | `6 / 2 / 0 / 5` | `5 / 11` | [`cisco_asav_by_snmp.yaml`](../templates/network-devices/cisco_asav_by_snmp.yaml) |
| 208 | **Cisco Catalyst 3750V2-24FS by SNMP** (`Cisco Catalyst 3750V2-24FS by SNMP`) | `network-devices` | `15 / 8 / 0 / 8` | `4 / 24` | [`cisco_catalyst_3750v2-24fs_by_snmp.yaml`](../templates/network-devices/cisco_catalyst_3750v2-24fs_by_snmp.yaml) |
| 209 | **Cisco Catalyst 3750V2-24PS by SNMP** (`Cisco Catalyst 3750V2-24PS by SNMP`) | `network-devices` | `15 / 8 / 0 / 8` | `4 / 24` | [`cisco_catalyst_3750v2-24ps_by_snmp.yaml`](../templates/network-devices/cisco_catalyst_3750v2-24ps_by_snmp.yaml) |
| 210 | **Cisco Catalyst 3750V2-24TS by SNMP** (`Cisco Catalyst 3750V2-24TS by SNMP`) | `network-devices` | `15 / 8 / 0 / 8` | `4 / 24` | [`cisco_catalyst_3750v2-24ts_by_snmp.yaml`](../templates/network-devices/cisco_catalyst_3750v2-24ts_by_snmp.yaml) |
| 211 | **Cisco Catalyst 3750V2-48PS by SNMP** (`Cisco Catalyst 3750V2-48PS by SNMP`) | `network-devices` | `15 / 8 / 0 / 8` | `4 / 24` | [`cisco_catalyst_3750v2-48ps_by_snmp.yaml`](../templates/network-devices/cisco_catalyst_3750v2-48ps_by_snmp.yaml) |
| 212 | **Cisco Catalyst 3750V2-48TS by SNMP** (`Cisco Catalyst 3750V2-48TS by SNMP`) | `network-devices` | `15 / 8 / 0 / 8` | `4 / 24` | [`cisco_catalyst_3750v2-48ts_by_snmp.yaml`](../templates/network-devices/cisco_catalyst_3750v2-48ts_by_snmp.yaml) |
| 213 | **Cisco IOS by SNMP** (`Cisco IOS by SNMP`) | `network-devices` | `23 / 8 / 0 / 8` | `3 / 37` | [`cisco_ios_by_snmp.yaml`](../templates/network-devices/cisco_ios_by_snmp.yaml) |
| 214 | **Cisco IOS prior to 12.0_3_T by SNMP** (`Cisco IOS prior to 12.0_3_T by SNMP`) | `network-devices` | `21 / 9 / 1 / 5` | `4 / 22` | [`cisco_ios_prior_to_12.0_3_t_by_snmp.yaml`](../templates/network-devices/cisco_ios_prior_to_12.0_3_t_by_snmp.yaml) |
| 215 | **Cisco IOS versions 12.0_3_T-12.2_3.5 by SNMP** (`Cisco IOS versions 12.0_3_T-12.2_3.5 by SNMP`) | `network-devices` | `22 / 8 / 0 / 7` | `4 / 37` | [`cisco_ios_versions_12.0_3_t-12.2_3.5_by_snmp.yaml`](../templates/network-devices/cisco_ios_versions_12.0_3_t-12.2_3.5_by_snmp.yaml) |
| 216 | **Cisco Nexus 9000 Series by SNMP** (`Cisco Nexus 9000 Series by SNMP`) | `network-devices` | `14 / 8 / 0 / 8` | `4 / 38` | [`cisco_nexus_9000_series_by_snmp.yaml`](../templates/network-devices/cisco_nexus_9000_series_by_snmp.yaml) |
| 217 | **Cisco Secure Firewall Threat Defense by HTTP** (`Cisco Secure Firewall Threat Defense by HTTP`) | `network-devices` | `18 / 6 / 1 / 13` | `4 / 36` | [`cisco_secure_firewall_threat_defense_by_http.yaml`](../templates/network-devices/cisco_secure_firewall_threat_defense_by_http.yaml) |
| 218 | **Cradlepoint NCM v2 by HTTP** (`Cradlepoint NCM v2 by HTTP`) | `network-devices` | `5 / 3 / 3 / 1` | `4 / 13` | [`cradlepoint_ncm_v2_by_http.yaml`](../templates/network-devices/cradlepoint_ncm_v2_by_http.yaml) |
| 219 | **Cradlepoint NCM v2 device by HTTP** (`Cradlepoint NCM v2 device by HTTP`) | `network-devices` | `14 / 3 / 0 / 2` | `4 / 24` | [`cradlepoint_ncm_v2_device_by_http.yaml`](../templates/network-devices/cradlepoint_ncm_v2_device_by_http.yaml) |
| 220 | **D-Link DES 7200 by SNMP** (`D-Link DES 7200 by SNMP`) | `network-devices` | `17 / 9 / 1 / 5` | `3 / 26` | [`d-link_des_7200_by_snmp.yaml`](../templates/network-devices/d-link_des_7200_by_snmp.yaml) |
| 221 | **D-Link DES_DGS Switch by SNMP** (`D-Link DES_DGS Switch by SNMP`) | `network-devices` | `17 / 9 / 1 / 6` | `3 / 26` | [`d-link_des_dgs_switch_by_snmp.yaml`](../templates/network-devices/d-link_des_dgs_switch_by_snmp.yaml) |
| 222 | **Dell Force S-Series by SNMP** (`Dell Force S-Series by SNMP`) | `network-devices` | `12 / 6 / 0 / 6` | `3 / 28` | [`dell_force_s-series_by_snmp.yaml`](../templates/network-devices/dell_force_s-series_by_snmp.yaml) |
| 223 | **Extreme EXOS by SNMP** (`Extreme EXOS by SNMP`) | `network-devices` | `20 / 13 / 1 / 5` | `3 / 27` | [`extreme_exos_by_snmp.yaml`](../templates/network-devices/extreme_exos_by_snmp.yaml) |
| 224 | **F5 Big-IP by SNMP** (`F5 Big-IP by SNMP`) | `network-devices` | `20 / 6 / 1 / 15` | `3 / 16` | [`f5_big-ip_by_snmp.yaml`](../templates/network-devices/f5_big-ip_by_snmp.yaml) |
| 225 | **FortiGate by HTTP** (`FortiGate by HTTP`) | `network-devices` | `31 / 19 / 4 / 5` | `5 / 60` | [`fortigate_by_http.yaml`](../templates/network-devices/fortigate_by_http.yaml) |
| 226 | **FortiGate by SNMP** (`FortiGate by SNMP`) | `network-devices` | `53 / 11 / 5 / 9` | `5 / 40` | [`fortigate_by_snmp.yaml`](../templates/network-devices/fortigate_by_snmp.yaml) |
| 227 | **Generic by SNMP** (`Generic by SNMP`) | `network-devices` | `12 / 6 / 0 / 0` | `2 / 4` | [`generic_by_snmp.yaml`](../templates/network-devices/generic_by_snmp.yaml) |
| 228 | **HP Comware HH3C by SNMP** (`HP Comware HH3C by SNMP`) | `network-devices` | `12 / 6 / 0 / 7` | `3 / 29` | [`hp_comware_hh3c_by_snmp.yaml`](../templates/network-devices/hp_comware_hh3c_by_snmp.yaml) |
| 229 | **HP Enterprise Switch by SNMP** (`HP Enterprise Switch by SNMP`) | `network-devices` | `15 / 9 / 1 / 8` | `3 / 28` | [`hp_enterprise_switch_by_snmp.yaml`](../templates/network-devices/hp_enterprise_switch_by_snmp.yaml) |
| 230 | **Huawei AR600 by SNMP** (`Huawei AR600 by SNMP`) | `network-devices` | `18 / 7 / 0 / 5` | `3 / 36` | [`huawei_ar600_by_snmp.yaml`](../templates/network-devices/huawei_ar600_by_snmp.yaml) |
| 231 | **Huawei VRP by SNMP** (`Huawei VRP by SNMP`) | `network-devices` | `12 / 6 / 0 / 5` | `4 / 25` | [`huawei_vrp_by_snmp.yaml`](../templates/network-devices/huawei_vrp_by_snmp.yaml) |
| 232 | **ICMP Ping** (`ICMP Ping`) | `network-devices` | `3 / 3 / 0 / 0` | `2 / 2` | [`icmp_ping.yaml`](../templates/network-devices/icmp_ping.yaml) |
| 233 | **Intel_Qlogic Infiniband by SNMP** (`Intel_Qlogic Infiniband by SNMP`) | `network-devices` | `14 / 7 / 0 / 5` | `5 / 27` | [`intel_qlogic_infiniband_by_snmp.yaml`](../templates/network-devices/intel_qlogic_infiniband_by_snmp.yaml) |
| 234 | **Juniper by SNMP** (`Juniper by SNMP`) | `network-devices` | `16 / 9 / 0 / 6` | `2 / 29` | [`juniper_by_snmp.yaml`](../templates/network-devices/juniper_by_snmp.yaml) |
| 235 | **Juniper MX by NETCONF** (`Juniper MX by NETCONF`) | `network-devices` | `19 / 6 / 0 / 14` | `3 / 36` | [`juniper_mx_by_netconf.yaml`](../templates/network-devices/juniper_mx_by_netconf.yaml) |
| 236 | **Juniper MX by SNMP** (`Juniper MX by SNMP`) | `network-devices` | `24 / 8 / 0 / 12` | `3 / 28` | [`juniper_mx_by_snmp.yaml`](../templates/network-devices/juniper_mx_by_snmp.yaml) |
| 237 | **Mellanox by SNMP** (`Mellanox by SNMP`) | `network-devices` | `13 / 7 / 1 / 7` | `2 / 37` | [`mellanox_by_snmp.yaml`](../templates/network-devices/mellanox_by_snmp.yaml) |
| 238 | **Mikrotik by SNMP** (`Mikrotik by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `2 / 34` | [`mikrotik_by_snmp.yaml`](../templates/network-devices/mikrotik_by_snmp.yaml) |
| 239 | **MikroTik CCR1009-7G-1C-1S+ by SNMP** (`MikroTik CCR1009-7G-1C-1S by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_ccr1009-7g-1c-1s_by_snmp.yaml`](../templates/network-devices/mikrotik_ccr1009-7g-1c-1s_by_snmp.yaml) |
| 240 | **MikroTik CCR1009-7G-1C-1S+PC by SNMP** (`MikroTik CCR1009-7G-1C-1SPC by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_ccr1009-7g-1c-1s_pc_by_snmp.yaml`](../templates/network-devices/mikrotik_ccr1009-7g-1c-1s_pc_by_snmp.yaml) |
| 241 | **MikroTik CCR1009-7G-1C-PC by SNMP** (`MikroTik CCR1009-7G-1C-PC by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_ccr1009-7g-1c-pc_by_snmp.yaml`](../templates/network-devices/mikrotik_ccr1009-7g-1c-pc_by_snmp.yaml) |
| 242 | **MikroTik CCR1016-12G by SNMP** (`MikroTik CCR1016-12G by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_ccr1016-12g_by_snmp.yaml`](../templates/network-devices/mikrotik_ccr1016-12g_by_snmp.yaml) |
| 243 | **MikroTik CCR1016-12S-1S+ by SNMP** (`MikroTik CCR1016-12S-1S by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_ccr1016-12s-1s_by_snmp.yaml`](../templates/network-devices/mikrotik_ccr1016-12s-1s_by_snmp.yaml) |
| 244 | **MikroTik CCR1036-12G-4S by SNMP** (`MikroTik CCR1036-12G-4S by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_ccr1036-12g-4s_by_snmp.yaml`](../templates/network-devices/mikrotik_ccr1036-12g-4s_by_snmp.yaml) |
| 245 | **MikroTik CCR1036-12G-4S-EM by SNMP** (`MikroTik CCR1036-12G-4S-EM by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_ccr1036-12g-4s-em_by_snmp.yaml`](../templates/network-devices/mikrotik_ccr1036-12g-4s-em_by_snmp.yaml) |
| 246 | **MikroTik CCR1036-8G-2S+ by SNMP** (`MikroTik CCR1036-8G-2S by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_ccr1036-8g-2s_by_snmp.yaml`](../templates/network-devices/mikrotik_ccr1036-8g-2s_by_snmp.yaml) |
| 247 | **MikroTik CCR1036-8G-2S+EM by SNMP** (`MikroTik CCR1036-8G-2SEM by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_ccr1036-8g-2s_em_by_snmp.yaml`](../templates/network-devices/mikrotik_ccr1036-8g-2s_em_by_snmp.yaml) |
| 248 | **MikroTik CCR1072-1G-8S+ by SNMP** (`MikroTik CCR1072-1G-8S by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_ccr1072-1g-8s_by_snmp.yaml`](../templates/network-devices/mikrotik_ccr1072-1g-8s_by_snmp.yaml) |
| 249 | **MikroTik CCR2004-16G-2S+ by SNMP** (`MikroTik CCR2004-16G-2S by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_ccr2004-16g-2s_by_snmp.yaml`](../templates/network-devices/mikrotik_ccr2004-16g-2s_by_snmp.yaml) |
| 250 | **MikroTik CCR2004-1G-12S+2XS by SNMP** (`MikroTik CCR2004-1G-12S2XS by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_ccr2004-1g-12s_2xs_by_snmp.yaml`](../templates/network-devices/mikrotik_ccr2004-1g-12s_2xs_by_snmp.yaml) |
| 251 | **MikroTik CRS106-1C-5S by SNMP** (`MikroTik CRS106-1C-5S by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_crs106-1c-5s_by_snmp.yaml`](../templates/network-devices/mikrotik_crs106-1c-5s_by_snmp.yaml) |
| 252 | **MikroTik CRS109-8G-1S-2HnD-IN by SNMP** (`MikroTik CRS109-8G-1S-2HnD-IN by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_crs109-8g-1s-2hnd-in_by_snmp.yaml`](../templates/network-devices/mikrotik_crs109-8g-1s-2hnd-in_by_snmp.yaml) |
| 253 | **MikroTik CRS112-8G-4S-IN by SNMP** (`MikroTik CRS112-8G-4S-IN by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_crs112-8g-4s-in_by_snmp.yaml`](../templates/network-devices/mikrotik_crs112-8g-4s-in_by_snmp.yaml) |
| 254 | **MikroTik CRS112-8P-4S-IN by SNMP** (`MikroTik CRS112-8P-4S-IN by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_crs112-8p-4s-in_by_snmp.yaml`](../templates/network-devices/mikrotik_crs112-8p-4s-in_by_snmp.yaml) |
| 255 | **MikroTik CRS125-24G-1S-2HnD-IN by SNMP** (`MikroTik CRS125-24G-1S-2HnD-IN by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_crs125-24g-1s-2hnd-in_by_snmp.yaml`](../templates/network-devices/mikrotik_crs125-24g-1s-2hnd-in_by_snmp.yaml) |
| 256 | **MikroTik CRS212-1G-10S-1S+IN by SNMP** (`MikroTik CRS212-1G-10S-1SIN by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_crs212-1g-10s-1s_in_by_snmp.yaml`](../templates/network-devices/mikrotik_crs212-1g-10s-1s_in_by_snmp.yaml) |
| 257 | **MikroTik CRS305-1G-4S+IN by SNMP** (`MikroTik CRS305-1G-4SIN by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_crs305-1g-4s_in_by_snmp.yaml`](../templates/network-devices/mikrotik_crs305-1g-4s_in_by_snmp.yaml) |
| 258 | **MikroTik CRS309-1G-8S+IN by SNMP** (`MikroTik CRS309-1G-8SIN by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_crs309-1g-8s_in_by_snmp.yaml`](../templates/network-devices/mikrotik_crs309-1g-8s_in_by_snmp.yaml) |
| 259 | **MikroTik CRS312-4C+8XG-RM by SNMP** (`MikroTik CRS312-4C8XG-RM by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_crs312-4c_8xg-rm_by_snmp.yaml`](../templates/network-devices/mikrotik_crs312-4c_8xg-rm_by_snmp.yaml) |
| 260 | **MikroTik CRS317-1G-16S+RM by SNMP** (`MikroTik CRS317-1G-16SRM by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_crs317-1g-16s_rm_by_snmp.yaml`](../templates/network-devices/mikrotik_crs317-1g-16s_rm_by_snmp.yaml) |
| 261 | **MikroTik CRS326-24G-2S+IN by SNMP** (`MikroTik CRS326-24G-2SIN by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_crs326-24g-2s_in_by_snmp.yaml`](../templates/network-devices/mikrotik_crs326-24g-2s_in_by_snmp.yaml) |
| 262 | **MikroTik CRS326-24G-2S+RM by SNMP** (`MikroTik CRS326-24G-2SRM by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_crs326-24g-2s_rm_by_snmp.yaml`](../templates/network-devices/mikrotik_crs326-24g-2s_rm_by_snmp.yaml) |
| 263 | **MikroTik CRS326-24S+2Q+RM by SNMP** (`MikroTik CRS326-24S2QRM by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_crs326-24s_2q_rm_by_snmp.yaml`](../templates/network-devices/mikrotik_crs326-24s_2q_rm_by_snmp.yaml) |
| 264 | **MikroTik CRS328-24P-4S+RM by SNMP** (`MikroTik CRS328-24P-4SRM by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_crs328-24p-4s_rm_by_snmp.yaml`](../templates/network-devices/mikrotik_crs328-24p-4s_rm_by_snmp.yaml) |
| 265 | **MikroTik CRS328-4C-20S-4S+RM by SNMP** (`MikroTik CRS328-4C-20S-4SRM by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_crs328-4c-20s-4s_rm_by_snmp.yaml`](../templates/network-devices/mikrotik_crs328-4c-20s-4s_rm_by_snmp.yaml) |
| 266 | **MikroTik CRS354-48G-4S+2Q+RM by SNMP** (`MikroTik CRS354-48G-4S2QRM by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_crs354-48g-4s_2q_rm_by_snmp.yaml`](../templates/network-devices/mikrotik_crs354-48g-4s_2q_rm_by_snmp.yaml) |
| 267 | **MikroTik CRS354-48P-4S+2Q+RM by SNMP** (`MikroTik CRS354-48P-4S2QRM by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_crs354-48p-4s_2q_rm_by_snmp.yaml`](../templates/network-devices/mikrotik_crs354-48p-4s_2q_rm_by_snmp.yaml) |
| 268 | **MikroTik CSS326-24G-2S+RM by SNMP** (`MikroTik CSS326-24G-2SRM by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_css326-24g-2s_rm_by_snmp.yaml`](../templates/network-devices/mikrotik_css326-24g-2s_rm_by_snmp.yaml) |
| 269 | **MikroTik CSS610-8G-2S+IN by SNMP** (`MikroTik CSS610-8G-2SIN by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_css610-8g-2s_in_by_snmp.yaml`](../templates/network-devices/mikrotik_css610-8g-2s_in_by_snmp.yaml) |
| 270 | **MikroTik FiberBox by SNMP** (`MikroTik FiberBox by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_fiberbox_by_snmp.yaml`](../templates/network-devices/mikrotik_fiberbox_by_snmp.yaml) |
| 271 | **MikroTik hEX by SNMP** (`MikroTik hEX by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_hex_by_snmp.yaml`](../templates/network-devices/mikrotik_hex_by_snmp.yaml) |
| 272 | **MikroTik hEX lite by SNMP** (`MikroTik hEX lite by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_hex_lite_by_snmp.yaml`](../templates/network-devices/mikrotik_hex_lite_by_snmp.yaml) |
| 273 | **MikroTik hEX PoE by SNMP** (`MikroTik hEX PoE by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_hex_poe_by_snmp.yaml`](../templates/network-devices/mikrotik_hex_poe_by_snmp.yaml) |
| 274 | **MikroTik hEX PoE lite by SNMP** (`MikroTik hEX PoE lite by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_hex_poe_lite_by_snmp.yaml`](../templates/network-devices/mikrotik_hex_poe_lite_by_snmp.yaml) |
| 275 | **MikroTik hEX S by SNMP** (`MikroTik hEX S by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_hex_s_by_snmp.yaml`](../templates/network-devices/mikrotik_hex_s_by_snmp.yaml) |
| 276 | **MikroTik netPower 15FR by SNMP** (`MikroTik netPower 15FR by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_netpower_15fr_by_snmp.yaml`](../templates/network-devices/mikrotik_netpower_15fr_by_snmp.yaml) |
| 277 | **MikroTik netPower 16P by SNMP** (`MikroTik netPower 16P by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_netpower_16p_by_snmp.yaml`](../templates/network-devices/mikrotik_netpower_16p_by_snmp.yaml) |
| 278 | **MikroTik netPower Lite 7R by SNMP** (`MikroTik netPower Lite 7R by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_netpower_lite_7r_by_snmp.yaml`](../templates/network-devices/mikrotik_netpower_lite_7r_by_snmp.yaml) |
| 279 | **MikroTik PowerBox by SNMP** (`MikroTik PowerBox by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_powerbox_by_snmp.yaml`](../templates/network-devices/mikrotik_powerbox_by_snmp.yaml) |
| 280 | **MikroTik PowerBox Pro by SNMP** (`MikroTik PowerBox Pro by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_powerbox_pro_by_snmp.yaml`](../templates/network-devices/mikrotik_powerbox_pro_by_snmp.yaml) |
| 281 | **MikroTik RB1100AHx4 by SNMP** (`MikroTik RB1100AHx4 by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_rb1100ahx4_by_snmp.yaml`](../templates/network-devices/mikrotik_rb1100ahx4_by_snmp.yaml) |
| 282 | **MikroTik RB1100AHx4 Dude Edition by SNMP** (`MikroTik RB1100AHx4 Dude Edition by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_rb1100ahx4_dude_edition_by_snmp.yaml`](../templates/network-devices/mikrotik_rb1100ahx4_dude_edition_by_snmp.yaml) |
| 283 | **MikroTik RB2011iL-IN by SNMP** (`MikroTik RB2011iL-IN by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_rb2011il-in_by_snmp.yaml`](../templates/network-devices/mikrotik_rb2011il-in_by_snmp.yaml) |
| 284 | **MikroTik RB2011iL-RM by SNMP** (`MikroTik RB2011iL-RM by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_rb2011il-rm_by_snmp.yaml`](../templates/network-devices/mikrotik_rb2011il-rm_by_snmp.yaml) |
| 285 | **MikroTik RB2011iLS-IN by SNMP** (`MikroTik RB2011iLS-IN by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_rb2011ils-in_by_snmp.yaml`](../templates/network-devices/mikrotik_rb2011ils-in_by_snmp.yaml) |
| 286 | **MikroTik RB2011UiAS-IN by SNMP** (`MikroTik RB2011UiAS-IN by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_rb2011uias-in_by_snmp.yaml`](../templates/network-devices/mikrotik_rb2011uias-in_by_snmp.yaml) |
| 287 | **MikroTik RB2011UiAS-RM by SNMP** (`MikroTik RB2011UiAS-RM by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_rb2011uias-rm_by_snmp.yaml`](../templates/network-devices/mikrotik_rb2011uias-rm_by_snmp.yaml) |
| 288 | **MikroTik RB260GS by SNMP** (`MikroTik RB260GS by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_rb260gs_by_snmp.yaml`](../templates/network-devices/mikrotik_rb260gs_by_snmp.yaml) |
| 289 | **MikroTik RB260GSP by SNMP** (`MikroTik RB260GSP by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_rb260gsp_by_snmp.yaml`](../templates/network-devices/mikrotik_rb260gsp_by_snmp.yaml) |
| 290 | **MikroTik RB3011UiAS-RM by SNMP** (`MikroTik RB3011UiAS-RM by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_rb3011uias-rm_by_snmp.yaml`](../templates/network-devices/mikrotik_rb3011uias-rm_by_snmp.yaml) |
| 291 | **MikroTik RB4011iGS+RM by SNMP** (`MikroTik RB4011iGSRM by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_rb4011igs_rm_by_snmp.yaml`](../templates/network-devices/mikrotik_rb4011igs_rm_by_snmp.yaml) |
| 292 | **MikroTik RB5009UG+S+IN by SNMP** (`MikroTik RB5009UGSIN by SNMP`) | `network-devices` | `23 / 10 / 1 / 8` | `3 / 34` | [`mikrotik_rb5009ug_s_in_by_snmp.yaml`](../templates/network-devices/mikrotik_rb5009ug_s_in_by_snmp.yaml) |
| 293 | **Morningstar ProStar MPPT by SNMP** (`Morningstar ProStar MPPT by SNMP`) | `network-devices` | `22 / 55 / 3 / 1` | `4 / 16` | [`morningstar_prostar_mppt_by_snmp.yaml`](../templates/network-devices/morningstar_prostar_mppt_by_snmp.yaml) |
| 294 | **Morningstar ProStar PWM by SNMP** (`Morningstar ProStar PWM by SNMP`) | `network-devices` | `19 / 54 / 3 / 1` | `4 / 16` | [`morningstar_prostar_pwm_by_snmp.yaml`](../templates/network-devices/morningstar_prostar_pwm_by_snmp.yaml) |
| 295 | **Morningstar SunSaver MPPT by SNMP** (`Morningstar SunSaver MPPT by SNMP`) | `network-devices` | `22 / 40 / 3 / 1` | `4 / 16` | [`morningstar_sunsaver_mppt_by_snmp.yaml`](../templates/network-devices/morningstar_sunsaver_mppt_by_snmp.yaml) |
| 296 | **Morningstar SureSine by SNMP** (`Morningstar SureSine by SNMP`) | `network-devices` | `8 / 16 / 2 / 1` | `4 / 16` | [`morningstar_suresine_by_snmp.yaml`](../templates/network-devices/morningstar_suresine_by_snmp.yaml) |
| 297 | **Morningstar TriStar MPPT 600V by SNMP** (`Morningstar TriStar MPPT 600V by SNMP`) | `network-devices` | `18 / 65 / 4 / 1` | `4 / 16` | [`morningstar_tristar_mppt_600v_by_snmp.yaml`](../templates/network-devices/morningstar_tristar_mppt_600v_by_snmp.yaml) |
| 298 | **Morningstar TriStar MPPT by SNMP** (`Morningstar TriStar MPPT by SNMP`) | `network-devices` | `18 / 37 / 4 / 1` | `4 / 16` | [`morningstar_tristar_mppt_by_snmp.yaml`](../templates/network-devices/morningstar_tristar_mppt_by_snmp.yaml) |
| 299 | **Morningstar TriStar PWM by SNMP** (`Morningstar TriStar PWM by SNMP`) | `network-devices` | `10 / 35 / 1 / 6` | `4 / 16` | [`morningstar_tristar_pwm_by_snmp.yaml`](../templates/network-devices/morningstar_tristar_pwm_by_snmp.yaml) |
| 300 | **Netgear Fastpath by SNMP** (`Netgear Fastpath by SNMP`) | `network-devices` | `19 / 10 / 3 / 4` | `3 / 28` | [`netgear_fastpath_by_snmp.yaml`](../templates/network-devices/netgear_fastpath_by_snmp.yaml) |
| 301 | **Network Generic Device by SNMP** (`Network Generic Device by SNMP`) | `network-devices` | `12 / 6 / 0 / 2` | `2 / 19` | [`network_generic_device_by_snmp.yaml`](../templates/network-devices/network_generic_device_by_snmp.yaml) |
| 302 | **Palo Alto PA-440 by HTTP** (`Palo Alto PA-440 by HTTP`) | `network-devices` | `38 / 10 / 0 / 10` | `5 / 43` | [`palo_alto_pa-440_by_http.yaml`](../templates/network-devices/palo_alto_pa-440_by_http.yaml) |
| 303 | **QTech QSW by SNMP** (`QTech QSW by SNMP`) | `network-devices` | `22 / 14 / 2 / 4` | `3 / 26` | [`qtech_qsw_by_snmp.yaml`](../templates/network-devices/qtech_qsw_by_snmp.yaml) |
| 304 | **Ribbon SBC Edge by HTTP** (`Ribbon SBC Edge by HTTP`) | `network-devices` | `42 / 9 / 0 / 9` | `4 / 43` | [`ribbon_sbc_edge_by_http.yaml`](../templates/network-devices/ribbon_sbc_edge_by_http.yaml) |
| 305 | **Ribbon SBC SWe CE by HTTP** (`Ribbon SBC SWe CE by HTTP`) | `network-devices` | `15 / 8 / 3 / 6` | `4 / 21` | [`ribbon_sbc_swe_ce_by_http.yaml`](../templates/network-devices/ribbon_sbc_swe_ce_by_http.yaml) |
| 306 | **Ribbon SBC SWe Core by HTTP** (`Ribbon SBC SWe Core by HTTP`) | `network-devices` | `35 / 1 / 5 / 5` | `4 / 22` | [`ribbon_sbc_swe_core_by_http.yaml`](../templates/network-devices/ribbon_sbc_swe_core_by_http.yaml) |
| 307 | **Stormshield SNS by SNMP** (`Stormshield SNS by SNMP`) | `network-devices` | `55 / 10 / 2 / 10` | `5 / 15` | [`stormshield_sns_by_snmp.yaml`](../templates/network-devices/stormshield_sns_by_snmp.yaml) |
| 308 | **TP-LINK by SNMP** (`TP-LINK by SNMP`) | `network-devices` | `19 / 8 / 0 / 3` | `2 / 21` | [`tp-link_by_snmp.yaml`](../templates/network-devices/tp-link_by_snmp.yaml) |
| 309 | **Ubiquiti AirOS by SNMP** (`Ubiquiti AirOS by SNMP`) | `network-devices` | `22 / 8 / 2 / 1` | `3 / 20` | [`ubiquiti_airos_by_snmp.yaml`](../templates/network-devices/ubiquiti_airos_by_snmp.yaml) |
| 310 | **VeloCloud SD-WAN by HTTP** (`VeloCloud SD-WAN by HTTP`) | `network-devices` | `10 / 7 / 0 / 2` | `2 / 13` | [`velocloud_sd-wan_by_http.yaml`](../templates/network-devices/velocloud_sd-wan_by_http.yaml) |
| 311 | **VeloCloud SD-WAN Edge by HTTP** (`VeloCloud SD-WAN Edge by HTTP`) | `network-devices` | `27 / 6 / 0 / 3` | `2 / 11` | [`velocloud_sd-wan_edge_by_http.yaml`](../templates/network-devices/velocloud_sd-wan_edge_by_http.yaml) |
| 312 | **Vyatta Virtual Router by SNMP** (`Vyatta Virtual Router by SNMP`) | `network-devices` | `28 / 8 / 3 / 4` | `3 / 32` | [`vyatta_virtual_router_by_snmp.yaml`](../templates/network-devices/vyatta_virtual_router_by_snmp.yaml) |
| 313 | **ZYXEL AAM1212-51 IES-612 by SNMP** (`ZYXEL AAM1212-51 IES-612 by SNMP`) | `network-devices` | `11 / 6 / 0 / 4` | `4 / 7` | [`zyxel_aam1212-51_ies-612_by_snmp.yaml`](../templates/network-devices/zyxel_aam1212-51_ies-612_by_snmp.yaml) |
| 314 | **ZYXEL ES3500-8PD by SNMP** (`ZYXEL ES3500-8PD by SNMP`) | `network-devices` | `11 / 6 / 1 / 6` | `4 / 14` | [`zyxel_es3500-8pd_by_snmp.yaml`](../templates/network-devices/zyxel_es3500-8pd_by_snmp.yaml) |
| 315 | **ZYXEL GS-4012F by SNMP** (`ZYXEL GS-4012F by SNMP`) | `network-devices` | `11 / 6 / 1 / 4` | `4 / 8` | [`zyxel_gs-4012f_by_snmp.yaml`](../templates/network-devices/zyxel_gs-4012f_by_snmp.yaml) |
| 316 | **ZYXEL IES-500x by SNMP** (`ZYXEL IES-500x by SNMP`) | `network-devices` | `8 / 3 / 0 / 9` | `5 / 11` | [`zyxel_ies-500x_by_snmp.yaml`](../templates/network-devices/zyxel_ies-500x_by_snmp.yaml) |
| 317 | **ZYXEL IES-6000 by SNMP** (`ZYXEL IES-6000 by SNMP`) | `network-devices` | `8 / 3 / 0 / 9` | `4 / 11` | [`zyxel_ies-6000_by_snmp.yaml`](../templates/network-devices/zyxel_ies-6000_by_snmp.yaml) |
| 318 | **ZYXEL IES1248-51 by SNMP** (`ZYXEL IES1248-51 by SNMP`) | `network-devices` | `11 / 6 / 0 / 5` | `4 / 7` | [`zyxel_ies1248-51_by_snmp.yaml`](../templates/network-devices/zyxel_ies1248-51_by_snmp.yaml) |
| 319 | **ZYXEL MES-3528 by SNMP** (`ZYXEL MES-3528 by SNMP`) | `network-devices` | `11 / 6 / 1 / 3` | `4 / 13` | [`zyxel_mes-3528_by_snmp.yaml`](../templates/network-devices/zyxel_mes-3528_by_snmp.yaml) |
| 320 | **ZYXEL MES3500-10 by SNMP** (`ZYXEL MES3500-10 by SNMP`) | `network-devices` | `11 / 6 / 1 / 6` | `4 / 14` | [`zyxel_mes3500-10_by_snmp.yaml`](../templates/network-devices/zyxel_mes3500-10_by_snmp.yaml) |
| 321 | **ZYXEL MES3500-24 by SNMP** (`ZYXEL MES3500-24 by SNMP`) | `network-devices` | `11 / 6 / 1 / 6` | `4 / 14` | [`zyxel_mes3500-24_by_snmp.yaml`](../templates/network-devices/zyxel_mes3500-24_by_snmp.yaml) |
| 322 | **ZYXEL MES3500-24S by SNMP** (`ZYXEL MES3500-24S by SNMP`) | `network-devices` | `12 / 7 / 1 / 6` | `4 / 14` | [`zyxel_mes3500-24s_by_snmp.yaml`](../templates/network-devices/zyxel_mes3500-24s_by_snmp.yaml) |
| 323 | **ZYXEL MGS-3712 by SNMP** (`ZYXEL MGS-3712 by SNMP`) | `network-devices` | `11 / 6 / 1 / 6` | `4 / 13` | [`zyxel_mgs-3712_by_snmp.yaml`](../templates/network-devices/zyxel_mgs-3712_by_snmp.yaml) |
| 324 | **ZYXEL MGS-3712F by SNMP** (`ZYXEL MGS-3712F by SNMP`) | `network-devices` | `11 / 6 / 1 / 6` | `4 / 13` | [`zyxel_mgs-3712f_by_snmp.yaml`](../templates/network-devices/zyxel_mgs-3712f_by_snmp.yaml) |
| 325 | **ZYXEL MGS3520-28x by SNMP** (`ZYXEL MGS3520-28x by SNMP`) | `network-devices` | `12 / 7 / 1 / 6` | `5 / 14` | [`zyxel_mgs3520-28x_by_snmp.yaml`](../templates/network-devices/zyxel_mgs3520-28x_by_snmp.yaml) |
| 326 | **ZYXEL XGS-4728F by SNMP** (`ZYXEL XGS-4728F by SNMP`) | `network-devices` | `11 / 6 / 1 / 7` | `4 / 14` | [`zyxel_xgs-4728f_by_snmp.yaml`](../templates/network-devices/zyxel_xgs-4728f_by_snmp.yaml) |
| 327 | **AIX by Zabbix agent** (`AIX by Zabbix agent`) | `operating-systems` | `44 / 10 / 4 / 3` | `2 / 12` | [`aix_by_zabbix_agent.yaml`](../templates/operating-systems/aix_by_zabbix_agent.yaml) |
| 328 | **FreeBSD by Zabbix agent** (`FreeBSD by Zabbix agent`) | `operating-systems` | `30 / 12 / 5 / 2` | `2 / 9` | [`freebsd_by_zabbix_agent.yaml`](../templates/operating-systems/freebsd_by_zabbix_agent.yaml) |
| 329 | **HP-UX by Zabbix agent** (`HP-UX by Zabbix agent`) | `operating-systems` | `18 / 6 / 3 / 2` | `2 / 9` | [`hp-ux_by_zabbix_agent.yaml`](../templates/operating-systems/hp-ux_by_zabbix_agent.yaml) |
| 330 | **Linux by Prom** (`Linux by Prom`) | `operating-systems` | `34 / 12 / 7 / 3` | `2 / 33` | [`linux_by_prom.yaml`](../templates/operating-systems/linux_by_prom.yaml) |
| 331 | **Linux by SNMP** (`Linux by SNMP`) | `operating-systems` | `34 / 10 / 5 / 5` | `2 / 33` | [`linux_by_snmp.yaml`](../templates/operating-systems/linux_by_snmp.yaml) |
| 332 | **Linux by Zabbix agent** (`Linux by Zabbix agent`) | `operating-systems` | `46 / 16 / 8 / 3` | `2 / 27` | [`linux_by_zabbix_agent.yaml`](../templates/operating-systems/linux_by_zabbix_agent.yaml) |
| 333 | **Linux by Zabbix agent active** (`Linux by Zabbix agent active`) | `operating-systems` | `46 / 16 / 8 / 3` | `2 / 26` | [`linux_by_zabbix_agent_active.yaml`](../templates/operating-systems/linux_by_zabbix_agent_active.yaml) |
| 334 | **macOS by Zabbix agent** (`macOS by Zabbix agent`) | `operating-systems` | `20 / 9 / 3 / 1` | `2 / 9` | [`macos_by_zabbix_agent.yaml`](../templates/operating-systems/macos_by_zabbix_agent.yaml) |
| 335 | **OpenBSD by Zabbix agent** (`OpenBSD by Zabbix agent`) | `operating-systems` | `31 / 12 / 5 / 2` | `2 / 9` | [`openbsd_by_zabbix_agent.yaml`](../templates/operating-systems/openbsd_by_zabbix_agent.yaml) |
| 336 | **Solaris by Zabbix agent** (`Solaris by Zabbix agent`) | `operating-systems` | `28 / 12 / 5 / 2` | `2 / 9` | [`solaris_by_zabbix_agent.yaml`](../templates/operating-systems/solaris_by_zabbix_agent.yaml) |
| 337 | **Windows by SNMP** (`Windows by SNMP`) | `operating-systems` | `15 / 7 / 1 / 3` | `2 / 31` | [`windows_by_snmp.yaml`](../templates/operating-systems/windows_by_snmp.yaml) |
| 338 | **Windows by Zabbix agent** (`Windows by Zabbix agent`) | `operating-systems` | `73 / 21 / 5 / 7` | `2 / 56` | [`windows_by_zabbix_agent.yaml`](../templates/operating-systems/windows_by_zabbix_agent.yaml) |
| 339 | **Windows by Zabbix agent active** (`Windows by Zabbix agent active`) | `operating-systems` | `73 / 22 / 5 / 7` | `2 / 57` | [`windows_by_zabbix_agent_active.yaml`](../templates/operating-systems/windows_by_zabbix_agent_active.yaml) |
| 340 | **APC Smart-UPS 2200 RM by SNMP** (`APC Smart-UPS 2200 RM by SNMP`) | `power` | `26 / 22 / 3 / 6` | `4 / 10` | [`apc_smart-ups_2200_rm_by_snmp.yaml`](../templates/power/apc_smart-ups_2200_rm_by_snmp.yaml) |
| 341 | **APC Smart-UPS 3000 XLM by SNMP** (`APC Smart-UPS 3000 XLM by SNMP`) | `power` | `26 / 22 / 3 / 6` | `4 / 10` | [`apc_smart-ups_3000_xlm_by_snmp.yaml`](../templates/power/apc_smart-ups_3000_xlm_by_snmp.yaml) |
| 342 | **APC Smart-UPS RT 1000 RM XL by SNMP** (`APC Smart-UPS RT 1000 RM XL by SNMP`) | `power` | `26 / 22 / 3 / 6` | `4 / 10` | [`apc_smart-ups_rt_1000_rm_xl_by_snmp.yaml`](../templates/power/apc_smart-ups_rt_1000_rm_xl_by_snmp.yaml) |
| 343 | **APC Smart-UPS RT 1000 XL by SNMP** (`APC Smart-UPS RT 1000 XL by SNMP`) | `power` | `26 / 22 / 3 / 6` | `4 / 10` | [`apc_smart-ups_rt_1000_xl_by_snmp.yaml`](../templates/power/apc_smart-ups_rt_1000_xl_by_snmp.yaml) |
| 344 | **APC Smart-UPS SRT 5000 by SNMP** (`APC Smart-UPS SRT 5000 by SNMP`) | `power` | `26 / 22 / 3 / 6` | `4 / 10` | [`apc_smart-ups_srt_5000_by_snmp.yaml`](../templates/power/apc_smart-ups_srt_5000_by_snmp.yaml) |
| 345 | **APC Smart-UPS SRT 8000 by SNMP** (`APC Smart-UPS SRT 8000 by SNMP`) | `power` | `26 / 22 / 3 / 6` | `4 / 10` | [`apc_smart-ups_srt_8000_by_snmp.yaml`](../templates/power/apc_smart-ups_srt_8000_by_snmp.yaml) |
| 346 | **APC UPS by SNMP** (`APC UPS by SNMP`) | `power` | `26 / 22 / 3 / 6` | `3 / 10` | [`apc_ups_by_snmp.yaml`](../templates/power/apc_ups_by_snmp.yaml) |
| 347 | **APC UPS Galaxy 3500 by SNMP** (`APC UPS Galaxy 3500 by SNMP`) | `power` | `26 / 22 / 3 / 6` | `4 / 10` | [`apc_ups_galaxy_3500_by_snmp.yaml`](../templates/power/apc_ups_galaxy_3500_by_snmp.yaml) |
| 348 | **APC UPS Symmetra LX by SNMP** (`APC UPS Symmetra LX by SNMP`) | `power` | `26 / 22 / 3 / 6` | `4 / 10` | [`apc_ups_symmetra_lx_by_snmp.yaml`](../templates/power/apc_ups_symmetra_lx_by_snmp.yaml) |
| 349 | **APC UPS Symmetra RM by SNMP** (`APC UPS Symmetra RM by SNMP`) | `power` | `26 / 22 / 3 / 6` | `4 / 10` | [`apc_ups_symmetra_rm_by_snmp.yaml`](../templates/power/apc_ups_symmetra_rm_by_snmp.yaml) |
| 350 | **APC UPS Symmetra RX by SNMP** (`APC UPS Symmetra RX by SNMP`) | `power` | `26 / 22 / 3 / 6` | `4 / 10` | [`apc_ups_symmetra_rx_by_snmp.yaml`](../templates/power/apc_ups_symmetra_rx_by_snmp.yaml) |
| 351 | **HPE MSA 2040 Storage by HTTP** (`HPE MSA 2040 Storage by HTTP`) | `san` | `24 / 5 / 0 / 10` | `5 / 12` | [`hpe_msa_2040_storage_by_http.yaml`](../templates/san/hpe_msa_2040_storage_by_http.yaml) |
| 352 | **HPE MSA 2060 Storage by HTTP** (`HPE MSA 2060 Storage by HTTP`) | `san` | `24 / 5 / 0 / 10` | `5 / 12` | [`hpe_msa_2060_storage_by_http.yaml`](../templates/san/hpe_msa_2060_storage_by_http.yaml) |
| 353 | **HPE Primera by HTTP** (`HPE Primera by HTTP`) | `san` | `24 / 2 / 1 / 6` | `5 / 15` | [`hpe_primera_by_http.yaml`](../templates/san/hpe_primera_by_http.yaml) |
| 354 | **Huawei OceanStor 5300 V5 by SNMP** (`Huawei OceanStor 5300 V5 by SNMP`) | `san` | `16 / 7 / 1 / 8` | `5 / 16` | [`huawei_oceanstor_5300_v5_by_snmp.yaml`](../templates/san/huawei_oceanstor_5300_v5_by_snmp.yaml) |
| 355 | **Huawei OceanStor Dorado by SNMP** (`Huawei OceanStor Dorado by SNMP`) | `san` | `24 / 7 / 1 / 8` | `5 / 13` | [`huawei_oceanstor_dorado_by_snmp.yaml`](../templates/san/huawei_oceanstor_dorado_by_snmp.yaml) |
| 356 | **NetApp AFF A700 by HTTP** (`NetApp AFF A700 by HTTP`) | `san` | `34 / 2 / 3 / 9` | `4 / 4` | [`netapp_aff_a700_by_http.yaml`](../templates/san/netapp_aff_a700_by_http.yaml) |
| 357 | **NetApp FAS3220 by SNMP** (`NetApp FAS3220 by SNMP`) | `san` | `16 / 7 / 0 / 5` | `4 / 21` | [`netapp_fas3220_by_snmp.yaml`](../templates/san/netapp_fas3220_by_snmp.yaml) |
| 358 | **Pure Storage FlashArray v1 by HTTP** (`Pure Storage FlashArray v1 by HTTP`) | `san` | `37 / 10 / 4 / 10` | `4 / 31` | [`pure_storage_flasharray_v1_by_http.yaml`](../templates/san/pure_storage_flasharray_v1_by_http.yaml) |
| 359 | **Pure Storage FlashArray v2 by HTTP** (`Pure Storage FlashArray v2 by HTTP`) | `san` | `44 / 14 / 4 / 10` | `4 / 29` | [`pure_storage_flasharray_v2_by_http.yaml`](../templates/san/pure_storage_flasharray_v2_by_http.yaml) |
| 360 | **Chassis by IPMI** (`Chassis by IPMI`) | `server-hardware` | `1 / 0 / 0 / 2` | `3 / 4` | [`chassis_by_ipmi.yaml`](../templates/server-hardware/chassis_by_ipmi.yaml) |
| 361 | **Cisco UCS by SNMP** (`Cisco UCS by SNMP`) | `server-hardware` | `12 / 6 / 0 / 9` | `4 / 31` | [`cisco_ucs_by_snmp.yaml`](../templates/server-hardware/cisco_ucs_by_snmp.yaml) |
| 362 | **Cisco UCS Manager by SNMP** (`Cisco UCS Manager by SNMP`) | `server-hardware` | `9 / 3 / 0 / 10` | `4 / 40` | [`cisco_ucs_manager_by_snmp.yaml`](../templates/server-hardware/cisco_ucs_manager_by_snmp.yaml) |
| 363 | **Dell iDRAC by SNMP** (`Dell iDRAC by SNMP`) | `server-hardware` | `28 / 10 / 1 / 12` | `4 / 38` | [`dell_idrac_by_snmp.yaml`](../templates/server-hardware/dell_idrac_by_snmp.yaml) |
| 364 | **DELL PowerEdge R660 by HTTP** (`DELL PowerEdge R660 by HTTP`) | `server-hardware` | `14 / 13 / 4 / 8` | `4 / 16` | [`dell_poweredge_r660_by_http.yaml`](../templates/server-hardware/dell_poweredge_r660_by_http.yaml) |
| 365 | **DELL PowerEdge R660 by SNMP** (`DELL PowerEdge R660 by SNMP`) | `server-hardware` | `28 / 10 / 1 / 12` | `4 / 38` | [`dell_poweredge_r660_by_snmp.yaml`](../templates/server-hardware/dell_poweredge_r660_by_snmp.yaml) |
| 366 | **DELL PowerEdge R720 by HTTP** (`DELL PowerEdge R720 by HTTP`) | `server-hardware` | `14 / 13 / 4 / 8` | `4 / 16` | [`dell_poweredge_r720_by_http.yaml`](../templates/server-hardware/dell_poweredge_r720_by_http.yaml) |
| 367 | **DELL PowerEdge R720 by SNMP** (`DELL PowerEdge R720 by SNMP`) | `server-hardware` | `28 / 10 / 1 / 12` | `4 / 38` | [`dell_poweredge_r720_by_snmp.yaml`](../templates/server-hardware/dell_poweredge_r720_by_snmp.yaml) |
| 368 | **DELL PowerEdge R740 by HTTP** (`DELL PowerEdge R740 by HTTP`) | `server-hardware` | `14 / 13 / 4 / 8` | `4 / 16` | [`dell_poweredge_r740_by_http.yaml`](../templates/server-hardware/dell_poweredge_r740_by_http.yaml) |
| 369 | **DELL PowerEdge R740 by SNMP** (`DELL PowerEdge R740 by SNMP`) | `server-hardware` | `28 / 10 / 1 / 12` | `4 / 38` | [`dell_poweredge_r740_by_snmp.yaml`](../templates/server-hardware/dell_poweredge_r740_by_snmp.yaml) |
| 370 | **DELL PowerEdge R750 by HTTP** (`DELL PowerEdge R750 by HTTP`) | `server-hardware` | `14 / 13 / 4 / 8` | `4 / 16` | [`dell_poweredge_r750_by_http.yaml`](../templates/server-hardware/dell_poweredge_r750_by_http.yaml) |
| 371 | **DELL PowerEdge R750 by SNMP** (`DELL PowerEdge R750 by SNMP`) | `server-hardware` | `28 / 10 / 1 / 12` | `4 / 38` | [`dell_poweredge_r750_by_snmp.yaml`](../templates/server-hardware/dell_poweredge_r750_by_snmp.yaml) |
| 372 | **DELL PowerEdge R820 by HTTP** (`DELL PowerEdge R820 by HTTP`) | `server-hardware` | `14 / 13 / 4 / 8` | `4 / 16` | [`dell_poweredge_r820_by_http.yaml`](../templates/server-hardware/dell_poweredge_r820_by_http.yaml) |
| 373 | **DELL PowerEdge R820 by SNMP** (`DELL PowerEdge R820 by SNMP`) | `server-hardware` | `28 / 10 / 1 / 12` | `4 / 38` | [`dell_poweredge_r820_by_snmp.yaml`](../templates/server-hardware/dell_poweredge_r820_by_snmp.yaml) |
| 374 | **DELL PowerEdge R840 by HTTP** (`DELL PowerEdge R840 by HTTP`) | `server-hardware` | `14 / 13 / 4 / 8` | `4 / 16` | [`dell_poweredge_r840_by_http.yaml`](../templates/server-hardware/dell_poweredge_r840_by_http.yaml) |
| 375 | **DELL PowerEdge R840 by SNMP** (`DELL PowerEdge R840 by SNMP`) | `server-hardware` | `28 / 10 / 1 / 12` | `4 / 38` | [`dell_poweredge_r840_by_snmp.yaml`](../templates/server-hardware/dell_poweredge_r840_by_snmp.yaml) |
| 376 | **HP iLO by SNMP** (`HP iLO by SNMP`) | `server-hardware` | `16 / 9 / 0 / 13` | `4 / 28` | [`hp_ilo_by_snmp.yaml`](../templates/server-hardware/hp_ilo_by_snmp.yaml) |
| 377 | **HPE iLO by HTTP** (`HPE iLO by HTTP`) | `server-hardware` | `2 / 1 / 0 / 9` | `4 / 15` | [`hpe_ilo_by_http.yaml`](../templates/server-hardware/hpe_ilo_by_http.yaml) |
| 378 | **HPE ProLiant BL460 by SNMP** (`HPE ProLiant BL460 by SNMP`) | `server-hardware` | `13 / 6 / 0 / 14` | `4 / 26` | [`hpe_proliant_bl460_by_snmp.yaml`](../templates/server-hardware/hpe_proliant_bl460_by_snmp.yaml) |
| 379 | **HPE ProLiant BL920 by SNMP** (`HPE ProLiant BL920 by SNMP`) | `server-hardware` | `13 / 6 / 0 / 14` | `4 / 26` | [`hpe_proliant_bl920_by_snmp.yaml`](../templates/server-hardware/hpe_proliant_bl920_by_snmp.yaml) |
| 380 | **HPE ProLiant DL360 by SNMP** (`HPE ProLiant DL360 by SNMP`) | `server-hardware` | `13 / 6 / 0 / 14` | `4 / 26` | [`hpe_proliant_dl360_by_snmp.yaml`](../templates/server-hardware/hpe_proliant_dl360_by_snmp.yaml) |
| 381 | **HPE ProLiant DL380 by SNMP** (`HPE ProLiant DL380 by SNMP`) | `server-hardware` | `13 / 6 / 0 / 14` | `4 / 26` | [`hpe_proliant_dl380_by_snmp.yaml`](../templates/server-hardware/hpe_proliant_dl380_by_snmp.yaml) |
| 382 | **HPE Synergy by HTTP** (`HPE Synergy by HTTP`) | `server-hardware` | `17 / 2 / 0 / 21` | `5 / 8` | [`hpe_synergy_by_http.yaml`](../templates/server-hardware/hpe_synergy_by_http.yaml) |
| 383 | **IBM IMM by SNMP** (`IBM IMM by SNMP`) | `server-hardware` | `15 / 10 / 0 / 6` | `4 / 15` | [`ibm_imm_by_snmp.yaml`](../templates/server-hardware/ibm_imm_by_snmp.yaml) |
| 384 | **Intel SR1530 IPMI** (`Intel SR1530 IPMI`) | `server-hardware` | `8 / 11 / 2 / 0` | `4 / 0` | [`intel_sr1530_ipmi.yaml`](../templates/server-hardware/intel_sr1530_ipmi.yaml) |
| 385 | **Intel SR1630 IPMI** (`Intel SR1630 IPMI`) | `server-hardware` | `11 / 21 / 2 / 0` | `4 / 0` | [`intel_sr1630_ipmi.yaml`](../templates/server-hardware/intel_sr1630_ipmi.yaml) |
| 386 | **SMART by Zabbix agent 2** (`SMART by Zabbix agent 2`) | `server-hardware` | `0 / 0 / 0 / 1` | `5 / 5` | [`smart_by_zabbix_agent_2.yaml`](../templates/server-hardware/smart_by_zabbix_agent_2.yaml) |
| 387 | **SMART by Zabbix agent 2 active** (`SMART by Zabbix agent 2 active`) | `server-hardware` | `0 / 0 / 0 / 1` | `5 / 5` | [`smart_by_zabbix_agent_2_active.yaml`](../templates/server-hardware/smart_by_zabbix_agent_2_active.yaml) |
| 388 | **Supermicro Aten by SNMP** (`Supermicro Aten by SNMP`) | `server-hardware` | `12 / 6 / 0 / 2` | `3 / 7` | [`supermicro_aten_by_snmp.yaml`](../templates/server-hardware/supermicro_aten_by_snmp.yaml) |
| 389 | **Asterisk by HTTP** (`Asterisk by HTTP`) | `telephony` | `26 / 9 / 4 / 4` | `3 / 13` | [`asterisk_by_http.yaml`](../templates/telephony/asterisk_by_http.yaml) |
| 390 | **Hikvision camera by HTTP** (`Hikvision camera by HTTP`) | `video-surveillance` | `29 / 7 / 2 / 2` | `7 / 9` | [`hikvision_camera_by_http.yaml`](../templates/video-surveillance/hikvision_camera_by_http.yaml) |

## 7. Diretórios Versionados nesta Instância

- [`../config/README.md`](../config/README.md) — Configurações globais, autenticação, housekeeping, macros, proxies e scripts globais
- [`../usuarios/README.md`](../usuarios/README.md) — Usuários, grupos, roles e auditoria sanitizada de alterações de senhas/tokens
- [`../templates/README.md`](../templates/README.md) · [`../hosts/README.md`](../hosts/README.md) · [`../maps/README.md`](../maps/README.md) — Exports YAML oficiais importáveis pelo Zabbix (Dry-Run & Rollback)
- [`../modules/README.md`](../modules/README.md) · [`../scripts/README.md`](../scripts/README.md) · [`../mediatypes/README.md`](../mediatypes/README.md) · [`../services-sla/README.md`](../services-sla/README.md) · [`../discovery/README.md`](../discovery/README.md)
- [`../server_files/README.md`](../server_files/README.md) — Arquivos locais do servidor (`/etc/zabbix`, `/etc/nginx`, `/etc/php*`, `alertscripts`, `externalscripts`, inventário SHA-256 dos módulos e overrides locais — 100% sanitizados)
- [`./SECURITY-AUDIT.md`](./SECURITY-AUDIT.md) — Relatório executivo P0–P3 de hardening e vulnerabilidades
