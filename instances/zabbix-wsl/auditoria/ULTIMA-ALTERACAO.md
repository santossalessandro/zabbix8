# Registro de Autoria da Última Alteração — `23.12.2026-00008`

- **Instância:** `zabbix-wsl`
- **Código do Commit:** `23.12.2026-00008`
- **Autor Principal no Git:** `Teste <teste@zabbix.local>`
- **Todos os Usuários Zabbix Envolvidos (2):** Teste, Zabbix Administrator (Admin)
- **Total de Eventos no Audit Log na Janela:** 4
- **Resumo:** 23.12.2026-00008 - zabbix-wsl: atualizar docs, infra, security_audit, usuarios (~8 arquivo(s)) [por Teste, Zabbix Administrator (Admin)]

## 1. Alterações por Objeto / Arquivo e Usuários Responsáveis

| Arquivo no Git | Escopo | Usuário(s) Responsável(is) (Zabbix / SO) | Cadeia Cronológica de Alterações |
| :--- | :--- | :--- | :--- |
| `README.md` | Zabbix (README.md) | **Teste, Zabbix Administrator (Admin)** | Snapshot atualizado |
| `infra/README.md` | Zabbix (infra) | **Teste, Zabbix Administrator (Admin)** | Snapshot atualizado |
| `infra/SECURITY-AUDIT.md` | Zabbix (infra) | **Teste, Zabbix Administrator (Admin)** | Snapshot atualizado |
| `infra/security-audit.yaml` | Zabbix (infra) | **Teste, Zabbix Administrator (Admin)** | Snapshot atualizado |
| `infra/zabbix-runtime.yaml` | Zabbix (infra) | **Teste, Zabbix Administrator (Admin)** | Snapshot atualizado |
| `usuarios/README.md` | Zabbix (usuarios · 4 alt.) | **Zabbix Administrator (Admin) (IP: 172.19.0.1), Teste (IP: 172.19.0.1)** | [18:47:57 Criação por Zabbix Administrator (Admin)] Usuário "Teste" (+user.username=Teste; +user.roleid=1; +user.autologout=0; +user.passwd=***REDACTED***; +1 campo(s)) ; [18:48:22 Execução por Zabbix Administrator (Admin)] Usuário "#1" ; [18:48:28 Alteração por Teste] Usuário "Teste" (user.autologin: DE "0" → PARA "1") ; [20:12:11 Execução por Teste] Usuário "#7" |
| `usuarios/password_and_auth_audit.yaml` | Zabbix (usuarios · 4 alt.) | **Zabbix Administrator (Admin) (IP: 172.19.0.1), Teste (IP: 172.19.0.1)** | [18:47:57 Criação por Zabbix Administrator (Admin)] Usuário "Teste" (+user.username=Teste; +user.roleid=1; +user.autologout=0; +user.passwd=***REDACTED***; +1 campo(s)) ; [18:48:22 Execução por Zabbix Administrator (Admin)] Usuário "#1" ; [18:48:28 Alteração por Teste] Usuário "Teste" (user.autologin: DE "0" → PARA "1") ; [20:12:11 Execução por Teste] Usuário "#7" |
| `usuarios/usuarios.yaml` | Zabbix (usuarios · 4 alt.) | **Zabbix Administrator (Admin) (IP: 172.19.0.1), Teste (IP: 172.19.0.1)** | [18:47:57 Criação por Zabbix Administrator (Admin)] Usuário "Teste" (+user.username=Teste; +user.roleid=1; +user.autologout=0; +user.passwd=***REDACTED***; +1 campo(s)) ; [18:48:22 Execução por Zabbix Administrator (Admin)] Usuário "#1" ; [18:48:28 Alteração por Teste] Usuário "Teste" (user.autologin: DE "0" → PARA "1") ; [20:12:11 Execução por Teste] Usuário "#7" |

## 2. Linha do Tempo Cronológica Completa (Zabbix Audit Log)

| # | Horário | Usuário Zabbix | IP | Ação | Objeto Afetado | Detalhe (`DE → PARA`) |
| :---: | :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | `2026-12-23T16:47:57Z` | **Zabbix Administrator (Admin)** | `172.19.0.1` | Criação | Usuário "Teste" | +user.username=Teste; +user.roleid=1; +user.autologout=0; +user.passwd=***REDACTED***; +1 campo(s) |
| 2 | `2026-12-23T16:48:22Z` | **Zabbix Administrator (Admin)** | `172.19.0.1` | Execução | Usuário "#1" | — |
| 3 | `2026-12-23T16:48:28Z` | **Teste** | `172.19.0.1` | Alteração | Usuário "Teste" | user.autologin: DE "0" → PARA "1" |
| 4 | `2026-12-23T18:12:11Z` | **Teste** | `172.19.0.1` | Execução | Usuário "#7" | — |
