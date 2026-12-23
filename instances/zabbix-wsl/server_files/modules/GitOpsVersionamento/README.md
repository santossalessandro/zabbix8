# GITOps & Versionamento — Módulo Nativo para Zabbix 8.0

Módulo nativo do Zabbix 8.0 Frontend que traz todo o ecossistema de **GitOps & Versionamento** para dentro do próprio Zabbix, comunicando-se diretamente com repositórios **GitHub**, **GitLab**, **Azure DevOps** ou **Gitea/Forgejo** no padrão sequencial de commit **`DD.MM.AAAA-NNNNN`**.

---

## Estrutura de Arquivos do Módulo

Conforme o padrão interno definido em [`../_ModuloBase_Zabbix8.x/README.md`](../_ModuloBase_Zabbix8.x/README.md) e a [estrutura oficial de módulos do Zabbix 8.0](https://www.zabbix.com/documentation/8.0/en/devel/modules/file_structure), todo o código do módulo está contido no diretório `GitOpsVersionamento/`.

```text
GitOpsVersionamento/
├── manifest.json                  # Metadados, actions, views e assets registrados
├── Module.php                     # Inicialização e inclusão do menu no frontend
├── actions/                       # Controllers, RBAC, exportação e conectores Git
│   ├── BaseJsonAction.php
│   ├── GitConnector.php
│   ├── GitOpsDb.php
│   ├── ReadmeBuilder.php          # Geração determinística dos README.md e catalog.json em cascata
│   ├── SshKeyAction.php
│   ├── SshGitConnector.php
│   ├── SshKeyManager.php
│   ├── ZabbixExporter.php
│   └── ...
├── views/                         # Views nativas do frontend Zabbix
│   ├── gitops.dashboard.php
│   ├── gitops.settings.php
│   ├── gitops.commit.view.php
│   └── gitops.help.php
├── assets/
│   ├── css/
│   │   └── gitops.css
│   └── js/
│       └── gitops-autosync.js
├── sql/                           # Schemas do banco exclusivo do módulo
│   ├── 01_provision_pgsql_role_and_db.sql
│   ├── schema_pgsql.sql
│   ├── schema_mysql.sql
│   └── schema_sqlite.sql
├── DATABASE_SECURITY.md           # Arquitetura de persistência e segurança
└── README.md                      # Documentação funcional e de instalação
```

### Conformidade com a Estrutura Obrigatória

| Item do padrão Zabbix 8.0 | Implementação | Situação |
| :--- | :--- | :--- |
| Diretório único do módulo | `GitOpsVersionamento/` | Conforme |
| `manifest.json` | Manifesto versão 2.0, namespace, actions e assets | Conforme |
| `Module.php` | Classe `Module extends CModule` e inicialização do menu | Conforme |
| `actions/` | Controllers separados por ação | Conforme |
| `views/` | Views PHP registradas no manifesto | Conforme |
| `assets/js/` e `assets/css/` | JavaScript e CSS declarados no manifesto | Conforme |
| Persistência fora do banco nativo do Zabbix | Banco exclusivo SQLite, PostgreSQL ou MySQL | Conforme |

As pastas `sql/` e o documento `DATABASE_SECURITY.md` são extensões específicas deste módulo e não alteram a estrutura obrigatória do Zabbix.

---

## Instalação e Registro no Zabbix 8.0

1. Copie o diretório completo `GitOpsVersionamento/` para o diretório `modules/` do frontend Zabbix 8.0.
2. Garanta que o usuário do PHP-FPM tenha permissão de leitura nos arquivos do módulo.
3. Acesse **Administração → Geral → Módulos** no Zabbix.
4. Execute **Verificar novos módulos**, localize **GITOps & Versionamento** e habilite-o.
5. Acesse **GITOps & Versionamento → Configurações** com uma conta Super Admin.
6. Configure o banco exclusivo do módulo e ao menos um repositório Git de destino.
7. Para repositórios SSH, instale `git` e `openssh-client` no frontend e provisione a chave para o usuário do PHP-FPM ou habilite a geração gerenciada conforme a seção **Configuração de Repositório via SSH**.
8. Teste a conexão antes da primeira sincronização.

Conexões HTTPS usam as APIs dos provedores diretamente pelo PHP/cURL. Conexões SSH usam o cliente `git` e o OpenSSH instalados no servidor.

Antes de cadastrar senhas de banco ou PATs, defina `ZABBIX_MODULE_MASTER_KEY` com um segredo aleatório de alta entropia no ambiente do PHP-FPM. O módulo falha de forma fechada e não grava novos segredos em texto claro quando a chave mestra ou o OpenSSL não estão disponíveis.

---

## Regras de Desenvolvimento e Conformidade

| Regra do molde Zabbix 8.0 | Aplicação neste módulo |
| :--- | :--- |
| Não armazenar credenciais de banco no código | Conforme. Credenciais não são hardcoded e os segredos persistidos são criptografados. |
| Não gravar diretamente no banco nativo do Zabbix | Conforme. O banco principal `zabbix`/`zabbix8` é explicitamente bloqueado para persistência operacional. |
| Usar a API para comunicação com o Zabbix | Conforme para leitura, exportação, importação e configuração do módulo. |
| Proteger senhas e tokens | Conforme por criptografia AES-256-GCM em repouso, campos write-only e sanitização antes do envio ao Git. |
| Não possuir gravação no sistema operacional | **Exceção controlada:** SQLite grava em `/var/lib/zabbix/gitops/`; o transporte SSH cria workspaces efêmeros `zabbix-gitops-*` no diretório temporário e, quando habilitada, a gestão de chaves grava em `/var/lib/zabbix/gitops/ssh-keys`. O código do módulo e o DocumentRoot não são alterados. |

Essa exceção deve ser considerada na homologação corporativa. Quando a política proibir persistência local, use PostgreSQL ou MySQL dedicado. Quando proibir também arquivos temporários, mantenha o transporte HTTPS/PAT, pois o cliente Git necessita materializar um workspace efêmero para criar o commit SSH.

Consulte [`DATABASE_SECURITY.md`](./DATABASE_SECURITY.md) para os controles de banco, criptografia e menor privilégio.

---

## Principais Funcionalidades

- **Menu lateral nativo com ícone clássico do Git** (`GITOps & Versionamento`):
  - **Histórico de Commits** (`gitops.dashboard`): exibe exclusivamente o **Histórico de Commits & Alterações GitOps** filtrado apenas por commits efetivos (sem poluir com `NO_CHANGES`), com barra de busca/pesquisa em tempo real e abertura da alteração em **nova aba** (`gitops.commit.view`, com Diff Lado a Lado *Antes vs Depois* ou Unificado, árvore hierárquica de arquivos com coluna redimensionável, Dry-Run e Rollback).
  - **Ajuda & FAQ** (`gitops.help`, acessível a **qualquer usuário com no mínimo permissão de visualização**, tanto pelo submenu lateral quanto pelo botão **❓ Ajuda & FAQ** no topo do *Histórico de Commits*): central pesquisável com toda a documentação do módulo, arquitetura, catálogo das 15 categorias e perguntas frequentes (incluindo orientação explícita de que **desfazer um commit ou retornar versão exige elevação de administrador do módulo**).
  - **Configurações** (`gitops.settings`, visibilidade controlada pelas **Roles + Grupos do Zabbix**): cadastro de repositórios Git (GitHub, GitLab, Azure DevOps e Gitea/Forgejo), agendamento automático (**a cada X minutos**), seleção das **15 categorias monitoradas**, matriz combinada de **Permissões (Roles & Grupos do Zabbix)**, **Infraestrutura & Segurança (P0–P3)** e **Logs de Execução**.
- **Controle de Acesso em Duas Camadas (RBAC Combinado: Role + Grupo de Usuários do Zabbix)**:
  - **Condição 1 — Roles do Zabbix (`Users → User roles`):** controla quais Roles podem *Visualizar Histórico & Comparar*, acessar *Configurações & Sync / Dry-Run* e quais Roles do tipo `Super Admin` podem *Executar Rollback Real* (`type = 3`, bloqueado para `Admin` e `User`).
  - **Condição 2 (Opcional) — Combinação com Grupos de Usuários do Zabbix (`Users → User groups`):** por segurança em profundidade, o administrador pode exigir individualmente para **Visualização**, **Configurações** e/ou **Rollback** que o usuário pertença também a um **Grupo de Usuários habilitado no Zabbix** (`Role E Grupo`). Ao ativar a exigência de grupo para **Rollback**, mesmo um usuário com Role `Super Admin` só poderá executar Rollback se pertencer ao grupo do Zabbix autorizado, com proteção anti-lockout na tela de Configurações e falha fechada (*fail-closed*) caso nenhum grupo esteja marcado.
  - **Autoria Nominal Completa & Múltiplos Coautores no Git:** consulta até 500 mutações reais por janela no `Audit Log` (filtrando logins/logouts diretamente na API), reconstrói **100% da cadeia cronológica `DE → PARA`** de cada arquivo mesmo quando 5, 10 ou dezenas de usuários editam simultaneamente o mesmo template no intervalo entre sincronizações, emite trailers oficiais **`Co-authored-by: Nome <email>`** (reconhecidos nativamente por GitHub, GitLab e Azure DevOps para exibir todos os coautores no commit), grava a linha do tempo numerada em `auditoria/ULTIMA-ALTERACAO.md` e registra também o **dono/sudo/reflog no SO** (`user:group`) para alterações em arquivos locais do servidor.
- **Conector Git com dois transportes**:
  - **HTTPS/PAT:** APIs REST nativas via PHP/cURL, sem dependência do `git` CLI.
  - **SSH:** cliente `git` + OpenSSH do servidor, autenticação não interativa e commits atômicos multi-arquivo.
  - O transporte é selecionado explicitamente no cadastro. **GitHub CLI não é oferecido**, pois depende de autenticação e estado globais do servidor e não acrescenta capacidade sobre HTTPS/PAT ou SSH.
  - **GitHub:** Git Data API com commits atômicos multi-arquivo e comparação remota via SHA-1 de blob (zero commits vazios).
  - **GitLab:** Repository Commits API atômico.
  - **Azure DevOps (`dev.azure.com`, `*.visualstudio.com` e Azure DevOps Server / TFS):** Git Pushes REST API v7.0 com commits atômicos multi-arquivo e comparação remota via `objectId` SHA-1.
  - **Gitea / Forgejo:** Contents API.
- **Formato de Commit padronizado**:
  - `DD.MM.AAAA-NNNNN - <instance_slug>: atualizar <categorias> (~N arquivo(s)) [por <usuário>]`
  - Atribuição automática do autor real detectado no **Zabbix Audit Log**.
- **Estrutura em Cascata de `README.md` & `catalog.json` dentro de `instances/<slug>/` (Padrão `zabbix8`)**:
  - Espelha dentro da pasta sincronizada da instância (ex.: `instances/zabbix-wsl/`) a mesma organização documental da raiz do repositório `zabbix8`: `README.md` na raiz da instância (com diagrama Mermaid, somatórios consolidados e árvore clicável), `docs/GITOPS-SCENARIOS.md`, `templates/` organizado em subpastas em cascata por grupo (`applications/`, `network-devices/`, `operating-systems/`, etc.) + `templates/README.md` + `templates/catalog.json`, `hosts/README.md` + `hosts/catalog.json`, `modules/README.md` + `modules/modules-inventory.yaml`, além de `README.md` dedicados em `usuarios/`, `config/`, `discovery/`, `maps/`, `mediatypes/`, `services-sla/`, `server_files/`, `infra/` e `auditoria/`.
  - **Recálculo determinístico automático:** sempre que houver inclusão, exclusão ou modificação em características ou somatórios de **Hosts** (`tags`, `macros`, `interfaces` Agent/SNMP/IPMI/JMX, templates vinculados, itens/triggers/graphs/LLD) ou de **Templates** (`items`, `graphs`, `discovery / LLD`, `triggers`, `tags`, `macros`, `dashboards`, `httpTests`), os `README.md` e `catalog.json` correspondentes são atualizados automaticamente no mesmo commit (sem timestamps voláteis, mantendo zero commits vazios).
- **15 Categorias Monitoradas (selecionáveis via checkboxes)**:
  - **9 via API Nativa do Zabbix:**
    1. `config` — Configurações Globais, Autenticação (LDAP/SAML/MFA/Políticas de Senha), Housekeeping, Macros Globais, Proxies e Scripts Globais.
    2. `usuarios` — Usuários, Grupos, Roles e trilha sanitizada de alterações de senhas, MFA e API tokens.
    3. `templates` — Templates em YAML oficial importável pelo Zabbix.
    4. `hosts` — Hosts e Host Groups em YAML oficial importável pelo Zabbix.
    5. `modules` — Módulos do Frontend registrados no Zabbix.
    6. `mediatypes` — Media Types e canais de notificação (segredos mascarados).
    7. `services_sla` — Serviços de TI (IT Services) e SLAs.
    8. `discovery` — Network Discovery, Actions e Janelas de Manutenção.
    9. `maps` — Mapas de Rede em YAML oficial importável pelo Zabbix.
  - **2 de Mapeamento de Infraestrutura & Auditoria de Segurança (Protocolo P0 → P3):**
    10. `infra` — Documentação automática em `infra/README.md`, `infra/zabbix-runtime.yaml`, `infra/zabbix-server-telemetry.yaml`, `infra/system-runtime.yaml` (SO, Kernel, CPU, RAM, Disco, PHP, Nginx, Docker) e `infra/database-summary.yaml` (PostgreSQL/TimescaleDB, extensões, TLS).
    11. `security_audit` — Auditoria contínua **Protocolo P0 → P3** (Score 0–100 + achados + remediações em `infra/SECURITY-AUDIT.md` e `infra/security-audit.yaml`, cobrindo HTTPS, PHP hardening, permissões de disco, conta `guest`, `autologout`, política de senhas, macros em texto claro, API tokens sem expiração, TLS do banco, TLS/PSK de proxies e agentes, Cluster HA, Audit Log, Housekeeping e DR GitOps).
  - **4 via Acesso Direto Somente-Leitura ao Servidor Zabbix (exclusivo do módulo nativo):**
    12. `fs_zabbix_conf` — `/etc/zabbix/*` (`zabbix.conf.php`, `zabbix_server.conf`, `zabbix_agent*.conf`, `nginx.conf`), `/etc/nginx/*.conf` e `/etc/php*/*.ini` (senhas/tokens sempre mascarados por `***REDACTED:sha256:<hash10>***`).
    13. `fs_scripts` — `/usr/lib/zabbix/alertscripts/*` e `/usr/lib/zabbix/externalscripts/*` (conteúdo sanitizado + permissões e hash SHA-256).
    14. `fs_modules_code` — `/usr/share/zabbix/modules/*`: inventário SHA-256 de todos os arquivos de cada módulo + `manifest.json`, `Module.php` e `sql/*.sql`, com opção para enviar também o código-fonte completo (`.php`, `.js`, `.css`, `.sql`).
    15. `fs_local_overrides` — `/usr/share/zabbix/local/*`, `brand.conf.php`, `maintenance.inc.php` e caminhos extras configuráveis (dentro da allowlist segura).

---

## Segurança & Conformidade (Regras Zabbix 8.0)

- **Zero credenciais hardcoded**: conexão ao banco de módulos (`modules_zabbix8`) via variáveis de ambiente (`ZBX_MODULES_DB_*`) / `$GLOBALS['DB']`.
- **Zero escrita no banco nativo `zabbix8`** e **zero escrita no DocumentRoot**; SQLite e workspaces SSH usam somente diretórios externos controlados.
- **Tokens PAT protegidos**: criptografados em repouso com **AES-256-GCM**, chave mestra obrigatória e campos *write-only* na interface (o token nunca retorna ao navegador).
- **Chaves SSH protegidas**: podem ser fornecidas externamente ou geradas por repositório mediante opt-in administrativo. A chave privada permanece somente no filesystem protegido, nunca vai ao navegador ou ao banco, e a ativação exige um `push --dry-run` bem-sucedido.
- **Sanitização anti-vazamento**: senhas, PSKs, macros secretas, chaves SMTP/LDAP/SAML e tokens são substituídos por `***REDACTED:sha256:<hash10>***` antes de ir para o Git — permitindo detectar quando uma credencial foi alterada sem nunca expor o segredo em texto claro.
- **Proteção CSRF nativa do Zabbix 8.0** em todas as ações de escrita e **validação anti-SSRF** nas URLs de repositórios, com resolução IPv4/IPv6, bloqueio padrão de redes privadas/reservadas e allowlists explícitas de host e porta.
- **PostgreSQL Advisory Lock** no agendamento automático (`gitops.autosync.tick`) para impedir execuções duplicadas simultâneas.

---

## Configuração de Repositório via SSH

O transporte SSH atende teste de conexão, histórico, diff, leitura para Dry-Run/Rollback e sincronização com push. O teste de escrita usa `git push --dry-run` e não altera a branch.

### Seleção de transporte

No cadastro do repositório, selecione **HTTPS (API + PAT)** ou **SSH**:

- HTTPS aceita exclusivamente URLs `https://`, sempre valida certificado e nome do host e exige PAT;
- SSH aceita os formatos `git@host:caminho` e `ssh://`, não utiliza PAT e exige autenticação não interativa;
- URLs em redes privadas ou reservadas são bloqueadas por padrão. Autorize somente destinos corporativos necessários em `ZBX_GITOPS_ALLOWED_GIT_HOSTS`;
- as portas padrão são `443` para HTTPS e `22` para SSH. Portas adicionais devem ser listadas em `ZBX_GITOPS_ALLOWED_GIT_PORTS`.

### Requisitos gerais

- `git` e `ssh` disponíveis no ambiente do PHP-FPM;
- função PHP `proc_open` habilitada;
- chave pública cadastrada no provedor Git com permissão de escrita;
- chave privada legível exclusivamente pelo usuário do PHP-FPM;
- `known_hosts` previamente validado, pois `StrictHostKeyChecking=yes` é obrigatório;
- autenticação não interativa. Chaves com passphrase exigem um `ssh-agent` acessível ao processo PHP-FPM.

Para serviços e containers, recomenda-se uma identidade técnica dedicada, com chave montada como secret somente leitura e permissão `0600`. Não cole a chave privada na interface do módulo, no banco ou no repositório.

### Geração gerenciada de chave por repositório

A geração pela interface é desabilitada por padrão. Para habilitá-la, o administrador da infraestrutura deve declarar no ambiente do PHP-FPM:

```text
ZBX_GITOPS_ALLOW_MANAGED_SSH_KEYS=1
ZBX_GITOPS_SSH_KEY_DIR=/var/lib/zabbix/gitops/ssh-keys
```

O diretório personalizado é opcional; o padrão é `/var/lib/zabbix/gitops/ssh-keys`. Ele deve estar fora do DocumentRoot e ser gravável exclusivamente pelo usuário do PHP-FPM. O fluxo exige uma conta **Super Admin** e ocorre em duas etapas:

1. **Gerar chave:** o servidor cria um ID aleatório não sobrescrevível e exibe somente a chave pública e o fingerprint. Azure DevOps recebe RSA 3072; os demais provedores recebem Ed25519.
2. Cadastre a chave pública no provedor com acesso apenas ao repositório necessário.
3. **Validar e ativar:** o módulo executa `git push --dry-run`; somente após sucesso a chave pendente passa a ser ativa.
4. Ao rotacionar, remova manualmente a chave pública anterior no provedor. A ativação remove a chave privada anterior do armazenamento local, mas não consegue revogar credenciais remotas.

O diretório recebe permissão `0700`, a chave privada `0600` e a pública `0644`. O navegador e o banco recebem apenas metadados públicos (`id`, algoritmo, fingerprint, chave pública e estado). Caminhos e argumentos de geração não são aceitos da interface, e links simbólicos são rejeitados.

### Configuração pelo OpenSSH do usuário do PHP-FPM

Exemplo de `~/.ssh/config` do usuário que executa o PHP-FPM:

```sshconfig
Host ssh.dev.azure.com
    HostName ssh.dev.azure.com
    User git
    IdentityFile ~/.ssh/id_rsa_azure
    IdentitiesOnly yes
```

O arquivo `~/.ssh/known_hosts` desse mesmo usuário deve conter a chave de host validada de `ssh.dev.azure.com`.

### Configuração por variáveis de ambiente

Também é possível declarar no pool PHP-FPM ou no container:

```text
ZBX_GITOPS_SSH_KEY_FILE=/run/secrets/zabbix_gitops_ssh_key
ZBX_GITOPS_SSH_KNOWN_HOSTS=/etc/zabbix/gitops_known_hosts
```

Os caminhos devem ser absolutos, apontar para arquivos existentes e ser legíveis pelo PHP-FPM. O módulo adiciona `BatchMode=yes`, `IdentitiesOnly=yes` quando há chave explícita, `StrictHostKeyChecking=yes` e desabilita prompts interativos do Git.

### URL SSH do Azure DevOps

Cadastre o repositório no formato:

```text
git@ssh.dev.azure.com:v3/Procergs/DOP/ZABBIX.modules
```

Em conexões SSH, o PAT não é utilizado. A URL HTTPS continua disponível somente como transporte alternativo via REST/PAT.

---

## Banco de Dados do Módulo (Assistente de Setup: SQLite 3 Local, PostgreSQL ou MySQL)

Assim que o módulo é habilitado e o **Super Admin** acessa **GITOps & Versionamento → Configurações**, um **Popup de Conexão com Banco de Dados** é exibido automaticamente oferecendo:

1. **Criar Banco Local em SQLite 3 (zero dependência externa):**
   - Cria `/var/lib/zabbix/gitops/gitops_versionamento.sqlite` (fora do DocumentRoot Web) pelo usuário do PHP-FPM (`zabbix`), aplicando permissões **`0700`** no diretório e **`0600`** no arquivo + `PRAGMA journal_mode=WAL` e `PRAGMA secure_delete=ON` via [`sql/schema_sqlite.sql`](./sql/schema_sqlite.sql).
2. **Conectar a um Banco Externo Dedicado (PostgreSQL 13+ ou MySQL 8.0 / MariaDB):**
   - Bloqueia automaticamente o uso do banco nativo do Zabbix (`zabbix` / `zabbix8`).
   - Armazena a senha criptografada em **AES-256-GCM** (*write-only*) no perfil do módulo via API oficial do Zabbix (`module.update`).
   - Scripts de menor privilégio (`zbx_gitops_app` / `zbx_modules_app`) e DDL:
     - [`sql/01_provision_pgsql_role_and_db.sql`](./sql/01_provision_pgsql_role_and_db.sql)
     - [`sql/schema_pgsql.sql`](./sql/schema_pgsql.sql)
     - [`sql/schema_mysql.sql`](./sql/schema_mysql.sql)

Consulte **[DATABASE_SECURITY.md](./DATABASE_SECURITY.md)** para a documentação completa das permissões de usuário no SO/SGBD, roles, scripts e criptografia.

Tabelas criadas:
- `gitops_repos` — Repositórios Git configurados e estado do último sync.
- `gitops_settings` — Configurações gerais, intervalo de Auto-Sync e categorias ativas.
- `gitops_sync_runs` — Histórico local de sincronizações, Dry-Runs e Rollbacks.
- `gitops_snapshot_hashes` — Hashes SHA-1 dos arquivos versionados.

---

## Permissões Recomendadas para o Token (PAT)

Esta seção se aplica somente ao transporte HTTPS. Repositórios SSH utilizam a chave do usuário do PHP-FPM.

- **GitHub (Fine-Grained PAT):** selecione o repositório desejado e conceda **Contents: Read and write** (`Metadata: Read-only` é adicionado automaticamente).
- **GitHub (Classic PAT):** escopo `repo`.
- **GitLab:** escopo `api` ou `write_repository`.
- **Azure DevOps:** escopo **Code → Read & write**.
- **Gitea / Forgejo:** permissão `write:repository`.
