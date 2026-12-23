# Arquivos Locais do Servidor Zabbix — Zabbix WSL (`zabbix-wsl/server_files`)

Coleta exclusiva do módulo nativo rodando dentro do servidor Zabbix 8.0 em modo **somente leitura** e com **sanitização determinística (`***REDACTED:sha256:<hash10>***`)** de qualquer senha, chave privada ou token.

## 1. Resumo Quantitativo por Escopo

| Escopo (`server_files/...`) | Arquivos Monitorados | Descrição |
| :--- | ---: | :--- |
| [`config/`](./config/) | **36** | Configurações do Zabbix Server/Web, Nginx e PHP (`/etc/zabbix`, `/etc/nginx`, `/etc/php*`) |
| [`scripts/`](./scripts/) | **2** | AlertScripts & ExternalScripts padrão (`/usr/lib/zabbix/*`) |
| [`modules/`](./modules/) | **68** | Inventário SHA-256 e manifestos dos módulos em `/usr/share/zabbix/modules` |
| [`local/`](./local/) | **8** | Overrides nativos (`/usr/share/zabbix/local`, `brand.conf.php`, `maintenance.inc.php`) |
| **Total Geral em `server_files/`** | **114** | **100% monitorado contra alterações no servidor** |

## 2. Listagem Completa de Todos os Artefatos Locais (114)

| # | Arquivo Capturado (`server_files/...`) | Escopo |
| ---: | :--- | :--- |
| 1 | [`config/etc_nginx/fastcgi.conf`](./config/etc_nginx/fastcgi.conf) | `config` |
| 2 | [`config/etc_nginx/http.d/nginx.conf`](./config/etc_nginx/http.d/nginx.conf) | `config` |
| 3 | [`config/etc_nginx/includes/access-log.conf`](./config/etc_nginx/includes/access-log.conf) | `config` |
| 4 | [`config/etc_nginx/includes/listen-ipv6-health.conf`](./config/etc_nginx/includes/listen-ipv6-health.conf) | `config` |
| 5 | [`config/etc_nginx/includes/listen-ipv6-ssl.conf`](./config/etc_nginx/includes/listen-ipv6-ssl.conf) | `config` |
| 6 | [`config/etc_nginx/includes/listen-ipv6.conf`](./config/etc_nginx/includes/listen-ipv6.conf) | `config` |
| 7 | [`config/etc_nginx/includes/real-ip.conf`](./config/etc_nginx/includes/real-ip.conf) | `config` |
| 8 | [`config/etc_nginx/includes/server-common.conf`](./config/etc_nginx/includes/server-common.conf) | `config` |
| 9 | [`config/etc_nginx/includes/server-ssl.conf`](./config/etc_nginx/includes/server-ssl.conf) | `config` |
| 10 | [`config/etc_nginx/includes/user.conf`](./config/etc_nginx/includes/user.conf) | `config` |
| 11 | [`config/etc_nginx/nginx.conf`](./config/etc_nginx/nginx.conf) | `config` |
| 12 | [`config/etc_php85/conf.d/00_bcmath.ini`](./config/etc_php85/conf.d/00_bcmath.ini) | `config` |
| 13 | [`config/etc_php85/conf.d/00_ctype.ini`](./config/etc_php85/conf.d/00_ctype.ini) | `config` |
| 14 | [`config/etc_php85/conf.d/00_curl.ini`](./config/etc_php85/conf.d/00_curl.ini) | `config` |
| 15 | [`config/etc_php85/conf.d/00_dom.ini`](./config/etc_php85/conf.d/00_dom.ini) | `config` |
| 16 | [`config/etc_php85/conf.d/00_fileinfo.ini`](./config/etc_php85/conf.d/00_fileinfo.ini) | `config` |
| 17 | [`config/etc_php85/conf.d/00_gd.ini`](./config/etc_php85/conf.d/00_gd.ini) | `config` |
| 18 | [`config/etc_php85/conf.d/00_gettext.ini`](./config/etc_php85/conf.d/00_gettext.ini) | `config` |
| 19 | [`config/etc_php85/conf.d/00_ldap.ini`](./config/etc_php85/conf.d/00_ldap.ini) | `config` |
| 20 | [`config/etc_php85/conf.d/00_mbstring.ini`](./config/etc_php85/conf.d/00_mbstring.ini) | `config` |
| 21 | [`config/etc_php85/conf.d/00_openssl.ini`](./config/etc_php85/conf.d/00_openssl.ini) | `config` |
| 22 | [`config/etc_php85/conf.d/00_pgsql.ini`](./config/etc_php85/conf.d/00_pgsql.ini) | `config` |
| 23 | [`config/etc_php85/conf.d/00_session.ini`](./config/etc_php85/conf.d/00_session.ini) | `config` |
| 24 | [`config/etc_php85/conf.d/00_simplexml.ini`](./config/etc_php85/conf.d/00_simplexml.ini) | `config` |
| 25 | [`config/etc_php85/conf.d/00_sockets.ini`](./config/etc_php85/conf.d/00_sockets.ini) | `config` |
| 26 | [`config/etc_php85/conf.d/00_sqlite3.ini`](./config/etc_php85/conf.d/00_sqlite3.ini) | `config` |
| 27 | [`config/etc_php85/conf.d/00_xmlwriter.ini`](./config/etc_php85/conf.d/00_xmlwriter.ini) | `config` |
| 28 | [`config/etc_php85/conf.d/01_xmlreader.ini`](./config/etc_php85/conf.d/01_xmlreader.ini) | `config` |
| 29 | [`config/etc_php85/php-fpm.conf`](./config/etc_php85/php-fpm.conf) | `config` |
| 30 | [`config/etc_php85/php-fpm.d/zabbix.conf`](./config/etc_php85/php-fpm.d/zabbix.conf) | `config` |
| 31 | [`config/etc_php85/php.ini`](./config/etc_php85/php.ini) | `config` |
| 32 | [`config/etc_zabbix/nginx.conf`](./config/etc_zabbix/nginx.conf) | `config` |
| 33 | [`config/etc_zabbix/nginx_ssl.conf`](./config/etc_zabbix/nginx_ssl.conf) | `config` |
| 34 | [`config/etc_zabbix/web/maintenance.inc.php`](./config/etc_zabbix/web/maintenance.inc.php) | `config` |
| 35 | [`config/etc_zabbix/web/zabbix.conf.php`](./config/etc_zabbix/web/zabbix.conf.php) | `config` |
| 36 | [`config/manifest.yaml`](./config/manifest.yaml) | `config` |
| 37 | [`local/maintenance.inc.php`](./local/maintenance.inc.php) | `local` |
| 38 | [`local/manifest.yaml`](./local/manifest.yaml) | `local` |
| 39 | [`local/zabbix_local/.htaccess`](./local/zabbix_local/.htaccess) | `local` |
| 40 | [`local/zabbix_local/README`](./local/zabbix_local/README) | `local` |
| 41 | [`local/zabbix_local/app/controllers/.gitignore`](./local/zabbix_local/app/controllers/.gitignore) | `local` |
| 42 | [`local/zabbix_local/app/partials/.gitignore`](./local/zabbix_local/app/partials/.gitignore) | `local` |
| 43 | [`local/zabbix_local/app/views/.gitignore`](./local/zabbix_local/app/views/.gitignore) | `local` |
| 44 | [`local/zabbix_local/conf/.gitignore`](./local/zabbix_local/conf/.gitignore) | `local` |
| 45 | [`modules/AdminTools/Module.php`](./modules/AdminTools/Module.php) | `modules` |
| 46 | [`modules/AdminTools/README.md`](./modules/AdminTools/README.md) | `modules` |
| 47 | [`modules/AdminTools/manifest.json`](./modules/AdminTools/manifest.json) | `modules` |
| 48 | [`modules/AdminToolsAudit/Module.php`](./modules/AdminToolsAudit/Module.php) | `modules` |
| 49 | [`modules/AdminToolsAudit/README.md`](./modules/AdminToolsAudit/README.md) | `modules` |
| 50 | [`modules/AdminToolsAudit/manifest.json`](./modules/AdminToolsAudit/manifest.json) | `modules` |
| 51 | [`modules/AdminToolsDiscovery/Module.php`](./modules/AdminToolsDiscovery/Module.php) | `modules` |
| 52 | [`modules/AdminToolsDiscovery/README.md`](./modules/AdminToolsDiscovery/README.md) | `modules` |
| 53 | [`modules/AdminToolsDiscovery/manifest.json`](./modules/AdminToolsDiscovery/manifest.json) | `modules` |
| 54 | [`modules/AdminToolsHomologacao/Module.php`](./modules/AdminToolsHomologacao/Module.php) | `modules` |
| 55 | [`modules/AdminToolsHomologacao/README.md`](./modules/AdminToolsHomologacao/README.md) | `modules` |
| 56 | [`modules/AdminToolsHomologacao/manifest.json`](./modules/AdminToolsHomologacao/manifest.json) | `modules` |
| 57 | [`modules/AdminToolsHosts/Module.php`](./modules/AdminToolsHosts/Module.php) | `modules` |
| 58 | [`modules/AdminToolsHosts/README.md`](./modules/AdminToolsHosts/README.md) | `modules` |
| 59 | [`modules/AdminToolsHosts/manifest.json`](./modules/AdminToolsHosts/manifest.json) | `modules` |
| 60 | [`modules/AdminToolsMaps/Module.php`](./modules/AdminToolsMaps/Module.php) | `modules` |
| 61 | [`modules/AdminToolsMaps/README.md`](./modules/AdminToolsMaps/README.md) | `modules` |
| 62 | [`modules/AdminToolsMaps/manifest.json`](./modules/AdminToolsMaps/manifest.json) | `modules` |
| 63 | [`modules/AdminToolsNotifications/Module.php`](./modules/AdminToolsNotifications/Module.php) | `modules` |
| 64 | [`modules/AdminToolsNotifications/README.md`](./modules/AdminToolsNotifications/README.md) | `modules` |
| 65 | [`modules/AdminToolsNotifications/manifest.json`](./modules/AdminToolsNotifications/manifest.json) | `modules` |
| 66 | [`modules/AdminToolsRequests/Module.php`](./modules/AdminToolsRequests/Module.php) | `modules` |
| 67 | [`modules/AdminToolsRequests/README.md`](./modules/AdminToolsRequests/README.md) | `modules` |
| 68 | [`modules/AdminToolsRequests/manifest.json`](./modules/AdminToolsRequests/manifest.json) | `modules` |
| 69 | [`modules/AdminToolsServerAdmin/Module.php`](./modules/AdminToolsServerAdmin/Module.php) | `modules` |
| 70 | [`modules/AdminToolsServerAdmin/README.md`](./modules/AdminToolsServerAdmin/README.md) | `modules` |
| 71 | [`modules/AdminToolsServerAdmin/manifest.json`](./modules/AdminToolsServerAdmin/manifest.json) | `modules` |
| 72 | [`modules/AdminToolsSshTerminal/Module.php`](./modules/AdminToolsSshTerminal/Module.php) | `modules` |
| 73 | [`modules/AdminToolsSshTerminal/README.md`](./modules/AdminToolsSshTerminal/README.md) | `modules` |
| 74 | [`modules/AdminToolsSshTerminal/manifest.json`](./modules/AdminToolsSshTerminal/manifest.json) | `modules` |
| 75 | [`modules/AdminToolsTemplates/Module.php`](./modules/AdminToolsTemplates/Module.php) | `modules` |
| 76 | [`modules/AdminToolsTemplates/README.md`](./modules/AdminToolsTemplates/README.md) | `modules` |
| 77 | [`modules/AdminToolsTemplates/manifest.json`](./modules/AdminToolsTemplates/manifest.json) | `modules` |
| 78 | [`modules/AdminToolsTriggerReview/Module.php`](./modules/AdminToolsTriggerReview/Module.php) | `modules` |
| 79 | [`modules/AdminToolsTriggerReview/README.md`](./modules/AdminToolsTriggerReview/README.md) | `modules` |
| 80 | [`modules/AdminToolsTriggerReview/manifest.json`](./modules/AdminToolsTriggerReview/manifest.json) | `modules` |
| 81 | [`modules/AdminToolsUserControl/Module.php`](./modules/AdminToolsUserControl/Module.php) | `modules` |
| 82 | [`modules/AdminToolsUserControl/README.md`](./modules/AdminToolsUserControl/README.md) | `modules` |
| 83 | [`modules/AdminToolsUserControl/manifest.json`](./modules/AdminToolsUserControl/manifest.json) | `modules` |
| 84 | [`modules/AiAssistant/Module.php`](./modules/AiAssistant/Module.php) | `modules` |
| 85 | [`modules/AiAssistant/README.md`](./modules/AiAssistant/README.md) | `modules` |
| 86 | [`modules/AiAssistant/manifest.json`](./modules/AiAssistant/manifest.json) | `modules` |
| 87 | [`modules/AuditPlus/Module.php`](./modules/AuditPlus/Module.php) | `modules` |
| 88 | [`modules/AuditPlus/manifest.json`](./modules/AuditPlus/manifest.json) | `modules` |
| 89 | [`modules/CentroOperacoes/Module.php`](./modules/CentroOperacoes/Module.php) | `modules` |
| 90 | [`modules/CentroOperacoes/README.md`](./modules/CentroOperacoes/README.md) | `modules` |
| 91 | [`modules/CentroOperacoes/manifest.json`](./modules/CentroOperacoes/manifest.json) | `modules` |
| 92 | [`modules/Explorer/Module.php`](./modules/Explorer/Module.php) | `modules` |
| 93 | [`modules/Explorer/README.md`](./modules/Explorer/README.md) | `modules` |
| 94 | [`modules/Explorer/manifest.json`](./modules/Explorer/manifest.json) | `modules` |
| 95 | [`modules/GeoMap2/README.md`](./modules/GeoMap2/README.md) | `modules` |
| 96 | [`modules/GeoMap2/manifest.json`](./modules/GeoMap2/manifest.json) | `modules` |
| 97 | [`modules/GitOpsVersionamento/Module.php`](./modules/GitOpsVersionamento/Module.php) | `modules` |
| 98 | [`modules/GitOpsVersionamento/README.md`](./modules/GitOpsVersionamento/README.md) | `modules` |
| 99 | [`modules/GitOpsVersionamento/manifest.json`](./modules/GitOpsVersionamento/manifest.json) | `modules` |
| 100 | [`modules/GitOpsVersionamento/sql/01_provision_pgsql_role_and_db.sql`](./modules/GitOpsVersionamento/sql/01_provision_pgsql_role_and_db.sql) | `modules` |
| 101 | [`modules/GitOpsVersionamento/sql/schema_mysql.sql`](./modules/GitOpsVersionamento/sql/schema_mysql.sql) | `modules` |
| 102 | [`modules/GitOpsVersionamento/sql/schema_pgsql.sql`](./modules/GitOpsVersionamento/sql/schema_pgsql.sql) | `modules` |
| 103 | [`modules/GitOpsVersionamento/sql/schema_sqlite.sql`](./modules/GitOpsVersionamento/sql/schema_sqlite.sql) | `modules` |
| 104 | [`modules/MultiItemValues/README.md`](./modules/MultiItemValues/README.md) | `modules` |
| 105 | [`modules/MultiItemValues/manifest.json`](./modules/MultiItemValues/manifest.json) | `modules` |
| 106 | [`modules/SLA/Module.php`](./modules/SLA/Module.php) | `modules` |
| 107 | [`modules/SLA/manifest.json`](./modules/SLA/manifest.json) | `modules` |
| 108 | [`modules/SalaControle/Module.php`](./modules/SalaControle/Module.php) | `modules` |
| 109 | [`modules/SalaControle/manifest.json`](./modules/SalaControle/manifest.json) | `modules` |
| 110 | [`modules/_ModuloBase_Zabbix7.x/README.md`](./modules/_ModuloBase_Zabbix7.x/README.md) | `modules` |
| 111 | [`modules/_ModuloBase_Zabbix8.x/README.md`](./modules/_ModuloBase_Zabbix8.x/README.md) | `modules` |
| 112 | [`modules/inventory.yaml`](./modules/inventory.yaml) | `modules` |
| 113 | [`scripts/README.md`](./scripts/README.md) | `scripts` |
| 114 | [`scripts/manifest.yaml`](./scripts/manifest.yaml) | `scripts` |
