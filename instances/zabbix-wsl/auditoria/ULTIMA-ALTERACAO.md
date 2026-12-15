# Registro de Autoria da Última Alteração — `15.12.2026-00002`

- **Instância:** `zabbix-wsl`
- **Código do Commit:** `15.12.2026-00002`
- **Autor Principal no Git:** `Zabbix Administrator (Admin) <gitops@zabbix.local>`
- **Todos os Usuários Zabbix Envolvidos (1):** Zabbix Administrator (Admin)
- **Total de Eventos no Audit Log na Janela:** 3
- **Resumo:** 15.12.2026-00002 - zabbix-wsl: atualizar fs_modules_code (~2 arquivo(s)) [por Zabbix Administrator (Admin)]

## 1. Alterações por Objeto / Arquivo e Usuários Responsáveis

| Arquivo no Git | Escopo | Usuário(s) Responsável(is) (Zabbix / SO) | Cadeia Cronológica de Alterações |
| :--- | :--- | :--- | :--- |
| `server_files/modules/GitOpsVersionamento/README.md` | Sistema / Servidor | **SO: uid=1000:gid=1000 (autor Git local: Alessandro da Costa Santos) \| Usuário Zabbix: Zabbix Administrator (Admin)** | Arquivo de configuração/script/módulo alterado no servidor |
| `server_files/modules/inventory.yaml` | Sistema / Servidor | **Usuário Zabbix: Zabbix Administrator (Admin)** | Arquivo de configuração/script/módulo alterado no servidor |

## 2. Linha do Tempo Cronológica Completa (Zabbix Audit Log)

| # | Horário | Usuário Zabbix | IP | Ação | Objeto Afetado | Detalhe (`DE → PARA`) |
| :---: | :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | `2026-12-15T12:10:25Z` | **Zabbix Administrator (Admin)** | `172.19.0.1` | Alteração | Usuário "Admin" | user.autologin: DE "0" → PARA "1" |
| 2 | `2026-12-15T12:17:00Z` | **Zabbix Administrator (Admin)** | `172.19.0.1` | Alteração | Usuário "Admin" | user.autologin: DE "1" → PARA "0" |
| 3 | `2026-12-15T12:23:14Z` | **Zabbix Administrator (Admin)** | `172.19.0.1` | Alteração | Módulo do Frontend "gitops.versionamento" | module.config: DE "[]" → PARA "{"db_bootstrap":{"configured":true,"mode":"sqlite","sqlite_p" |
