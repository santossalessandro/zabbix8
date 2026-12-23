# Registro de Autoria da Última Alteração — `23.12.2026-00003`

- **Instância:** `zabbix-wsl`
- **Código do Commit:** `23.12.2026-00003`
- **Autor Principal no Git:** `Zabbix Administrator (Admin) <admin@zabbix.local>`
- **Todos os Usuários Zabbix Envolvidos (1):** Zabbix Administrator (Admin)
- **Total de Eventos no Audit Log na Janela:** 3
- **Resumo:** 23.12.2026-00003 - zabbix-wsl: atualizar hosts, infra, security_audit (~6 arquivo(s)) [por Zabbix Administrator (Admin)]

## 1. Alterações por Objeto / Arquivo e Usuários Responsáveis

| Arquivo no Git | Escopo | Usuário(s) Responsável(is) (Zabbix / SO) | Cadeia Cronológica de Alterações |
| :--- | :--- | :--- | :--- |
| `hosts/index.yaml` | Zabbix (hosts · 3 alt.) | **Zabbix Administrator (Admin) (IP: 172.19.0.1)** | [15:27:15 Exclusão por Zabbix Administrator (Admin)] Host "TESTE ALESSANDRO" ; [15:30:26 Alteração por Zabbix Administrator (Admin)] Grupo de Hosts "Zabbix servers" (+hostgroup.hosts[714]; +hostgroup.hosts[714].hostgroupid=714; +hostgroup.hosts[714].hostid=10819) ; [15:30:26 Criação por Zabbix Administrator (Admin)] Host "TESTE ALESSANDRO" |
| `hosts/zabbix_servers/teste_alessandro.yaml` | Zabbix (hosts · 2 alt.) | **Zabbix Administrator (Admin) (IP: 172.19.0.1)** | [15:27:15 Exclusão por Zabbix Administrator (Admin)] Host "TESTE ALESSANDRO" ; [15:30:26 Criação por Zabbix Administrator (Admin)] Host "TESTE ALESSANDRO" |
| `infra/README.md` | Zabbix (infra) | **Zabbix Administrator (Admin)** | Snapshot atualizado |
| `infra/SECURITY-AUDIT.md` | Zabbix (infra) | **Zabbix Administrator (Admin)** | Snapshot atualizado |
| `infra/security-audit.yaml` | Zabbix (infra) | **Zabbix Administrator (Admin)** | Snapshot atualizado |
| `infra/zabbix-runtime.yaml` | Zabbix (infra) | **Zabbix Administrator (Admin)** | Snapshot atualizado |

## 2. Linha do Tempo Cronológica Completa (Zabbix Audit Log)

| # | Horário | Usuário Zabbix | IP | Ação | Objeto Afetado | Detalhe (`DE → PARA`) |
| :---: | :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | `2026-12-23T13:27:15Z` | **Zabbix Administrator (Admin)** | `172.19.0.1` | Exclusão | Host "TESTE ALESSANDRO" | — |
| 2 | `2026-12-23T13:30:26Z` | **Zabbix Administrator (Admin)** | `172.19.0.1` | Alteração | Grupo de Hosts "Zabbix servers" | +hostgroup.hosts[714]; +hostgroup.hosts[714].hostgroupid=714; +hostgroup.hosts[714].hostid=10819 |
| 3 | `2026-12-23T13:30:26Z` | **Zabbix Administrator (Admin)** | `172.19.0.1` | Criação | Host "TESTE ALESSANDRO" | — |
