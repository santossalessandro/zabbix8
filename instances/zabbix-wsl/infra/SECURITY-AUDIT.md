# Auditoria de Segurança & Hardening — Zabbix WSL (`zabbix-wsl`)

> Gerado automaticamente pelo módulo nativo **Zabbix 8.0 GITOps & Versionamento** (Protocolo P0 → P1 → P2 → P3).

## Resumo Executivo

| Indicador | Valor |
| :--- | :--- |
| **Score de Segurança** | **15/100** |
| **Nível de Risco** | **Crítico** |
| 🔴 Crítico | 1 |
| 🟠 Alto | 4 |
| 🟡 Médio | 5 |
| 🔵 Baixo | 1 |
| 🟢 Aprovado | 5 / 16 |

## Detalhamento por Fase (P0 → P3)

| Código | Fase | Severidade | Item | Achado | Remediação Recomendada |
| :--- | :---: | :---: | :--- | :--- | :--- |
| `P1-03` | P1 | 🔴 Crítico | Macros sensíveis armazenadas em Texto Claro (em vez de Secret Text / Vault) | Detectadas 2 macro(s) sensíveis como Text: Global {$SNMP_COMMUNITY}, Host(10328) {$ORACLE.EXPIRE.PASSWORD.MIN.WARN}. | Converta essas macros para Secret text (type=1) ou integre com HashiCorp Vault / CyberArk (type=2). |
| `P0-01` | P0 | 🟠 Alto | Frontend Zabbix operando sem HTTPS/TLS (HTTP puro) | Acesso atual em HTTP sem certificado TLS ativo detectado em /etc/zabbix/nginx_ssl.conf, expondo sessões, cookies e tokens Bearer na rede. | Habilite TLS 1.2/1.3 no Nginx ou em um Reverse Proxy com redirecionamento 301 HTTP→HTTPS e cabeçalhos HSTS/CSP/X-Frame-Options. |
| `P0-03` | P0 | 🟠 Alto | Permissões amplas em arquivos/diretórios críticos do Zabbix | Problemas detectados no filesystem: /etc/zabbix/web/zabbix.conf.php legível por todos os usuários do SO (mode 0664). | Restrinja zabbix.conf.php e zabbix_server.conf para 0640 (dono zabbix/root) e garanta 0755 (sem escrita para outros) nos diretórios de scripts. |
| `P0-05` | P0 | 🟠 Alto | Sessões sem expiração automática (autologout=0) ou autologin ativo | Contas ativas com risco de sequestro de sessão: autologin ativo em: Admin, Teste; sessão sem expiração (autologout=0) em: Admin, Teste. | Defina autologout entre 15m e 1h e desative autologin em todas as contas administrativas. |
| `P1-02` | P1 | 🟠 Alto | Política de senhas do Zabbix abaixo do padrão corporativo | Fraquezas detectadas: tamanho mínimo atual é 8 caracteres (recomendado >= 12); regras de complexidade incompletas (passwd_check_rules=8). | Em Users → Authentication, configure Minimum password length >= 12 e ative todas as regras de complexidade (maiúsculas, minúsculas, dígitos, símbolos e bloqueio de senhas fáceis). |
| `P0-02` | P0 | 🟡 Médio | Hardening de diretivas PHP abaixo do recomendado | Apontamentos em php.ini / php-fpm: expose_php=On (expõe cabeçalho X-Powered-By: PHP/8.5.13); session.cookie_httponly desativado. | Configure expose_php=Off, display_errors=Off, session.cookie_httponly=On (e session.cookie_secure=On quando HTTPS estiver ativo) em /etc/php*/conf.d/99-hardening.ini. |
| `P1-01` | P1 | 🟡 Médio | Conta padrão 'Admin' (Super Admin) ativa | A conta padrão Admin está ativa (Super Admins ativos: 1 — Admin). | Crie contas nominais individuais com MFA/LDAP/SAML para rastreabilidade e restrinja/desabilite a conta genérica Admin em produção. |
| `P1-04` | P1 | 🟡 Médio | Tokens de API Zabbix sem data de expiração definida | 2 token(s) ativo(s) sem expiração (expires_at=0): Zabbix Hub, zabbix-mcp-server. | Configure rotação periódica (90 ou 180 dias) em Users → API tokens. |
| `P1-05` | P1 | 🟡 Médio | Conexão Frontend → PostgreSQL sem criptografia TLS habilitada | $DB["ENCRYPTION"] está desativado em /etc/zabbix/web/zabbix.conf.php. | Habilite TLS no PostgreSQL e configure $DB["ENCRYPTION"] = true com certificados CA em zabbix.conf.php para ambientes de produção. |
| `P2-02` | P2 | 🟡 Médio | Hosts monitorados sem criptografia Agent TLS/PSK | 2 de 2 host(s) ativo(s) comunicam em texto claro (tls_connect=1): TESTE ALESSANDRO, Zabbix server. | Configure TLSConnect=psk e TLSAccept=psk (ou certificados) nos Zabbix Agents e nos hosts. |
| `P2-03` | P2 | 🔵 Baixo | Servidor Zabbix em modo Standalone (sem redundância HA) | Apenas 0 nó ativo e 0 nó standby detectado(s). | Para produção crítica, adicione um segundo nó zabbix-server com HANodeName apontando para o mesmo PostgreSQL altamente disponível. |
| `P0-04` | P0 | 🟢 Aprovado | Conta anônima 'guest' desabilitada | Usuário guest encontra-se desativado ou restrito pelo grupo Guests. | Manter o grupo Guests sempre desabilitado. |
| `P2-01` | P2 | 🟢 Aprovado | Comunicação com Proxies protegida (ou sem proxies abertos) | Proxies registrados: 0 (nenhum em comunicação aberta sem criptografia). | Ao adicionar novos proxies, configurar PSK ou TLS obrigatório desde o início. |
| `P3-01` | P3 | 🟢 Aprovado | Audit Log nativo do Zabbix habilitado | Trilha de auditoria ativa no Zabbix (auditlog_enabled=1). | Manter retenção adequada de auditoria no Housekeeping. |
| `P3-02` | P3 | 🟢 Aprovado | Housekeeping de histórico e auditoria ativo | Retenção automática configurada (hk_audit_mode=1, hk_history_mode=1). | Revisar periodicamente o crescimento de disco do banco. |
| `P3-03` | P3 | 🟢 Aprovado | Versionamento & Disaster Recovery GitOps automático ativo | 1 repositório(s) Git ativo(s) com sincronização automática a cada 15 min. | Realize testes periódicos de Dry-Run (importCompare) para validar a recuperabilidade. |
