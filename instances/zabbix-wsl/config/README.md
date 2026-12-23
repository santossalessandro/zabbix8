# Configurações Globais — Zabbix WSL (`zabbix-wsl/config`)

Parâmetros globais da instância Zabbix 8.0 exportados via API oficial com mascaramento automático (`SHA-256`) de segredos e PSKs.

## Somatórios de Configuração Global

| Recurso | Total | Detalhamento | Arquivo |
| :--- | ---: | :--- | :--- |
| **Settings Globais** | 1 | Tema, timezone, limites operacionais e `auditlog_enabled` | [`settings.yaml`](./settings.yaml) |
| **Autenticação & Senhas** | 1 | Políticas de complexidade, LDAP/SAML/MFA (segredos mascarados) | [`authentication.yaml`](./authentication.yaml) |
| **Housekeeping** | 1 | Políticas de retenção de histórico, trends e auditoria | [`housekeeping.yaml`](./housekeeping.yaml) |
| **Macros Globais** | **2** | Texto: `2` · Secret: `0` · Vault: `0` | [`macros_globais.yaml`](./macros_globais.yaml) |
| **Proxies Zabbix** | **0** | Proxies ativos/passivos registrados | [`proxies.yaml`](./proxies.yaml) |
| **Scripts Globais** | **3** | Ações/comandos cadastrados em *Alerts → Scripts* | [`scripts_globais.yaml`](./scripts_globais.yaml) |

## Listagem Completa de Scripts Globais (`Alerts → Scripts` — 3)

| # | ID | Nome do Script | Tipo | Escopo | Executar em |
| ---: | :--- | :--- | :--- | :--- | :--- |
| 1 | `3` | **Detect operating system** | `Script` | Manual host action | `Zabbix Server (Proxy)` |
| 2 | `1` | **Ping** | `Script` | Manual host action | `Zabbix Server (Proxy)` |
| 3 | `2` | **Traceroute** | `Script` | Manual host action | `Zabbix Server (Proxy)` |
