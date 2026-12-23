# Scripts da Instância — Zabbix WSL (`zabbix-wsl/scripts`)

Catálogo consolidado e pesquisável de **todos os scripts** configurados na interface do Zabbix 8.0 (*Alerts → Scripts*) e nos diretórios locais do servidor (`alertscripts` e `externalscripts`).

## 1. Resumo Quantitativo de Scripts

| Categoria de Script | Quantidade | Origem / Localização | Arquivo / Manifesto |
| :--- | ---: | :--- | :--- |
| **Scripts Globais Zabbix (`Alerts → Scripts`)** | **3** | API Nativa (`script.get`) | [`config/scripts_globais.yaml`](../../config/scripts_globais.yaml) |
| **AlertScripts no Servidor** | **0** | `/usr/lib/zabbix/alertscripts` | [`server_files/scripts/manifest.yaml`](../../server_files/scripts/manifest.yaml) |
| **ExternalScripts no Servidor** | **0** | `/usr/lib/zabbix/externalscripts` | [`server_files/scripts/manifest.yaml`](../../server_files/scripts/manifest.yaml) |
| **Total Geral de Scripts na Instância** | **3** | API + Filesystem Somente-Leitura | 100% sanitizado (`SHA-256`) |

## 2. Listagem Completa — Scripts Globais Zabbix (3)

| # | ID | Nome do Script | Tipo | Escopo | Executar em |
| ---: | :--- | :--- | :--- | :--- | :--- |
| 1 | `3` | **Detect operating system** | `Script` | Manual host action | `Zabbix Server (Proxy)` |
| 2 | `1` | **Ping** | `Script` | Manual host action | `Zabbix Server (Proxy)` |
| 3 | `2` | **Traceroute** | `Script` | Manual host action | `Zabbix Server (Proxy)` |

## 3. Listagem Completa — AlertScripts Locais (`/usr/lib/zabbix/alertscripts` — 0)

| # | Arquivo | Caminho no Servidor | Permissão | Dono | Tamanho | SHA-256 (12 chars) | Versionado em |
| ---: | :--- | :--- | :---: | :--- | ---: | :--- | :--- |
| 0 | *(nenhum arquivo em alertscripts)* | `/usr/lib/zabbix/alertscripts` | - | - | 0 B | - | - |

## 4. Listagem Completa — ExternalScripts Locais (`/usr/lib/zabbix/externalscripts` — 0)

| # | Arquivo | Caminho no Servidor | Permissão | Dono | Tamanho | SHA-256 (12 chars) | Versionado em |
| ---: | :--- | :--- | :---: | :--- | ---: | :--- | :--- |
| 0 | *(nenhum arquivo em externalscripts)* | `/usr/lib/zabbix/externalscripts` | - | - | 0 B | - | - |
