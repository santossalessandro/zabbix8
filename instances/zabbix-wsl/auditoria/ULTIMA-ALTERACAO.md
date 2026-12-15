# Registro de Autoria da Última Alteração — `15.12.2026-00001`

- **Instância:** `zabbix-wsl`
- **Código do Commit:** `15.12.2026-00001`
- **Usuário(s) Zabbix Responsável(is):** Zabbix Administrator (Admin)
- **Resumo:** 15.12.2026-00001 - zabbix-wsl: atualizar config, discovery, hosts, infra, security_audit (~531 arquivo(s)) [por Zabbix Administrator (Admin)]

## Alterações por Objeto / Arquivo e Usuário Responsável

| Arquivo no Git | Escopo | Usuário Responsável (Zabbix / SO) | Detalhe da Alteração |
| :--- | :--- | :--- | :--- |
| `config/authentication.yaml` | Zabbix (config) | **Zabbix Administrator (Admin)** | Snapshot atualizado |
| `config/housekeeping.yaml` | Zabbix (config) | **Zabbix Administrator (Admin)** | Snapshot atualizado |
| `config/macros_globais.yaml` | Zabbix (config) | **Zabbix Administrator (Admin)** | Snapshot atualizado |
| `config/proxies.yaml` | Zabbix (config) | **Zabbix Administrator (Admin)** | Snapshot atualizado |
| `config/scripts_globais.yaml` | Zabbix (config) | **Zabbix Administrator (Admin)** | Snapshot atualizado |
| `config/settings.yaml` | Zabbix (config) | **Zabbix Administrator (Admin)** | Snapshot atualizado |
| `discovery/actions.yaml` | Zabbix (discovery) | **Zabbix Administrator (Admin)** | Snapshot atualizado |
| `discovery/drules.yaml` | Zabbix (discovery) | **Zabbix Administrator (Admin)** | Snapshot atualizado |
| `hosts/index.yaml` | Zabbix (hosts) | **Zabbix Administrator (Admin)** | Snapshot atualizado |
| `hosts/zabbix_servers/zabbix_server.yaml` | Zabbix (hosts) | **Zabbix Administrator (Admin)** | Snapshot atualizado |
| `infra/README.md` | Zabbix (infra) | **Zabbix Administrator (Admin)** | Snapshot atualizado |
| `infra/SECURITY-AUDIT.md` | Zabbix (infra) | **Zabbix Administrator (Admin)** | Snapshot atualizado |
| `infra/database-summary.yaml` | Zabbix (infra) | **Zabbix Administrator (Admin)** | Snapshot atualizado |
| `infra/security-audit.yaml` | Zabbix (infra) | **Zabbix Administrator (Admin)** | Snapshot atualizado |
| `infra/system-runtime.yaml` | Zabbix (infra) | **Zabbix Administrator (Admin)** | Snapshot atualizado |
| `infra/zabbix-runtime.yaml` | Zabbix (infra) | **Zabbix Administrator (Admin)** | Snapshot atualizado |
| `infra/zabbix-server-telemetry.yaml` | Zabbix (infra) | **Zabbix Administrator (Admin)** | Snapshot atualizado |
| `maps/index.yaml` | Zabbix (maps) | **Zabbix Administrator (Admin)** | Snapshot atualizado |
| `maps/local_network.yaml` | Zabbix (maps) | **Zabbix Administrator (Admin)** | Snapshot atualizado |
| `mediatypes/mediatypes.yaml` | Zabbix (mediatypes) | **Zabbix Administrator (Admin)** | Snapshot atualizado |
| `modules/modules.yaml` | Zabbix (modules) | **Zabbix Administrator (Admin) (IP: 172.19.0.1)** | [Alteração] Módulo do Frontend "gitops.versionamento" (module.config: DE "[]" → PARA "{"db_bootstrap":{"configured":true,"mode":"sqlite","sqlite_p"); [Alteração] Módulo do Frontend "gitops.versionamento" (module.config: DE "{"db_bootstrap":{"configured":true,"mode":"env_pgsql","sqlit" → PARA "[]"); [Alteração] Módulo do Frontend "gitops.versionamento" (module.config: DE "{"db_bootstrap":{"configured":true,"mode":"sqlite","sqlite_p" → PARA "{"db_bootstrap":{"configured":true,"mode":"env_pgsql","sqlit") |
| `server_files/config/etc_nginx/fastcgi.conf` | Sistema / Servidor | **SO: zabbix(uid=1997):root \| Usuário Zabbix: Zabbix Administrator (Admin)** | Arquivo de configuração/script/módulo alterado no servidor |
| `server_files/config/etc_nginx/http.d/nginx.conf` | Sistema / Servidor | **SO: uid=1000:gid=1000 \| Usuário Zabbix: Zabbix Administrator (Admin)** | Arquivo de configuração/script/módulo alterado no servidor |
| `server_files/config/etc_nginx/includes/access-log.conf` | Sistema / Servidor | **SO: zabbix(uid=1997):zabbix \| Usuário Zabbix: Zabbix Administrator (Admin)** | Arquivo de configuração/script/módulo alterado no servidor |
| `server_files/config/etc_nginx/includes/listen-ipv6-health.conf` | Sistema / Servidor | **SO: zabbix(uid=1997):zabbix \| Usuário Zabbix: Zabbix Administrator (Admin)** | Arquivo de configuração/script/módulo alterado no servidor |
| `server_files/config/etc_nginx/includes/listen-ipv6-ssl.conf` | Sistema / Servidor | **SO: zabbix(uid=1997):zabbix \| Usuário Zabbix: Zabbix Administrator (Admin)** | Arquivo de configuração/script/módulo alterado no servidor |
| `server_files/config/etc_nginx/includes/listen-ipv6.conf` | Sistema / Servidor | **SO: zabbix(uid=1997):zabbix \| Usuário Zabbix: Zabbix Administrator (Admin)** | Arquivo de configuração/script/módulo alterado no servidor |
| `server_files/config/etc_nginx/includes/real-ip.conf` | Sistema / Servidor | **SO: zabbix(uid=1997):zabbix \| Usuário Zabbix: Zabbix Administrator (Admin)** | Arquivo de configuração/script/módulo alterado no servidor |
| `server_files/config/etc_nginx/includes/server-common.conf` | Sistema / Servidor | **SO: zabbix(uid=1997):zabbix \| Usuário Zabbix: Zabbix Administrator (Admin)** | Arquivo de configuração/script/módulo alterado no servidor |
| `server_files/config/etc_nginx/includes/server-ssl.conf` | Sistema / Servidor | **SO: zabbix(uid=1997):root \| Usuário Zabbix: Zabbix Administrator (Admin)** | Arquivo de configuração/script/módulo alterado no servidor |
| `server_files/config/etc_nginx/includes/user.conf` | Sistema / Servidor | **SO: zabbix(uid=1997):zabbix \| Usuário Zabbix: Zabbix Administrator (Admin)** | Arquivo de configuração/script/módulo alterado no servidor |
| `server_files/config/etc_nginx/nginx.conf` | Sistema / Servidor | **SO: zabbix(uid=1997):zabbix \| Usuário Zabbix: Zabbix Administrator (Admin)** | Arquivo de configuração/script/módulo alterado no servidor |
| `server_files/config/etc_php85/conf.d/00_bcmath.ini` | Sistema / Servidor | **SO: root(uid=0):root \| Usuário Zabbix: Zabbix Administrator (Admin)** | Arquivo de configuração/script/módulo alterado no servidor |
| `server_files/config/etc_php85/conf.d/00_ctype.ini` | Sistema / Servidor | **SO: root(uid=0):root \| Usuário Zabbix: Zabbix Administrator (Admin)** | Arquivo de configuração/script/módulo alterado no servidor |
| `server_files/config/etc_php85/conf.d/00_curl.ini` | Sistema / Servidor | **SO: root(uid=0):root \| Usuário Zabbix: Zabbix Administrator (Admin)** | Arquivo de configuração/script/módulo alterado no servidor |
| `server_files/config/etc_php85/conf.d/00_dom.ini` | Sistema / Servidor | **SO: root(uid=0):root \| Usuário Zabbix: Zabbix Administrator (Admin)** | Arquivo de configuração/script/módulo alterado no servidor |
| `server_files/config/etc_php85/conf.d/00_fileinfo.ini` | Sistema / Servidor | **SO: root(uid=0):root \| Usuário Zabbix: Zabbix Administrator (Admin)** | Arquivo de configuração/script/módulo alterado no servidor |
| `server_files/config/etc_php85/conf.d/00_gd.ini` | Sistema / Servidor | **SO: root(uid=0):root \| Usuário Zabbix: Zabbix Administrator (Admin)** | Arquivo de configuração/script/módulo alterado no servidor |
| `server_files/config/etc_php85/conf.d/00_gettext.ini` | Sistema / Servidor | **SO: root(uid=0):root \| Usuário Zabbix: Zabbix Administrator (Admin)** | Arquivo de configuração/script/módulo alterado no servidor |
| `server_files/config/etc_php85/conf.d/00_ldap.ini` | Sistema / Servidor | **SO: root(uid=0):root \| Usuário Zabbix: Zabbix Administrator (Admin)** | Arquivo de configuração/script/módulo alterado no servidor |
