# 🎛️ Ferramentas Administrativas - Terminal SSH | Módulo Zabbix 8.0

> Submódulo de Ferramentas Administrativas com controle granular de permissões por usuário, xterm.js, servidores salvos e verificação de PHP CLI

![Status](https://img.shields.io/badge/Status-Pronto%20para%20Produ%C3%A7%C3%A3o-brightgreen)
![Versão](https://img.shields.io/badge/Vers%C3%A3o-2.4.0-blue)
![Zabbix](https://img.shields.io/badge/Zabbix-8.0+-blue)
![xterm.js](https://img.shields.io/badge/xterm.js-v5.x-blue)

---

## 📌 Sobre este Módulo

> ⚠️ **Pré-requisito Obrigatório — Módulo Núcleo `Ferramentas Administrativas`:**
> Habilitar apenas este submódulo em **Administration → General → Modules** **não é suficiente** para que ele apareça no menu ou funcione. É obrigatório habilitar também o módulo núcleo **Ferramentas Administrativas** (`AdminTools`) e conceder as permissões ao usuário em **Ferramentas Administrativas → Configurações**.

Submódulo de **Ferramentas Administrativas** que fornece um **Terminal SSH Web** integrado ao Zabbix 8.0 com controle granular de acesso gerenciado pelo módulo núcleo **AdminTools** (apenas usuários com permissão `ssh_terminal = write` visualizam o menu e acessam o terminal, evitando exposição para todos os usuários do Zabbix).

### Funcionalidades
- 🔒 **Controle Granular de Acesso (via `AdminTools`)**: aparece exclusivamente em **Ferramentas Administrativas → Terminal SSH** e somente para usuários autorizados (Editores/Administradores com permissão `ssh_terminal`)
- 💻 **Terminal SSH Web**: acesso SSH interativo para qualquer host/IP e porta pelo navegador com xterm.js
- 👁️ **Prompt Oculto até Conectar**: o painel preto do terminal fica oculto até estabelecer conexão, com botões **Ocultar terminal**, **Mostrar terminal**, **Limpar tela** e **Colar**
- 📚 **Meus Servidores Salvos**: CRUD completo de servidores por usuário (salva identificação, host, porta e usuário — **nunca armazena a senha**)
- 🎨 **Temas Zabbix**: auto-detect Claro/Escuro/Azul
- 📋 **Paste/Clipboard**: colar texto no terminal via botão ou `Ctrl+V`
- 🔄 **Resize Dinâmico**: auto-fit do terminal ao redimensionar a janela
- 🎨 **Cores ANSI**: suporte a `htop`, `vim`, `nano`, `tail -f`
- 🔐 **Proteção TOFU (Known Hosts)**: bloqueia conexão se a chave SSH do servidor mudar inesperadamente
- ⏱️ **Idle Timeout & Audit Log**: timeout configurável em **Ferramentas Administrativas → Configurações** e registro completo na Auditoria
- 🐳 **Docker Detection**: detecção automática do host padrão (gateway Docker)

---

## ✨ Principais Características

### 💻 Terminal SSH (`admintools.ssh.terminal`)
- Terminal SSH web integrado ao Zabbix com **xterm.js**
- Conexão via worker CLI (`bin/ssh_worker.php`)
- I/O através de socket Unix privado
- Limitação de **5 sessões por usuário** (aumentado de 3)
- Timeout de inatividade configurável (padrão: 30 minutos, máx: 1440)
- Detecção automática do host Docker (gateway padrão)
- Port configurável (padrão: 22)
- Scrollback de 5000 linhas
- Suporte a cores ANSI completo

### 📚 Meus Servidores Salvos
- **Salvar**: identificação/nome, host/IP, porta e usuário (**a senha nunca é salva por segurança**)
- **Editar**: atualizar dados de servidor existente
- **Excluir**: remover servidor da lista
- **Carregar**: clicar no card preenche o formulário e foca diretamente no campo de senha para conectar
- **Isolamento**: lista privada por usuário do Zabbix (`userid`)
- **Storage**: `AdminTools/data/ssh_saved_servers.json` (com fallback automático para `AdminToolsSshTerminal/data/saved_servers.json`)

### 🎨 Temas Zabbix
- **Claro** (light-theme) - fundo branco, texto escuro
- **Escuro** (dark-theme, hc-dark) - fundo escuro, texto claro
- **Azul** (hc-blue) - tema azul institucional
- Auto-detect via `getUserTheme()`

### 📋 Paste/Clipboard
- Botão "📋 Colar" no terminal
- Colar texto da área de transferência
- Suporte a atalho Ctrl+Shift+V

### 🔄 Resize Dinâmico
- Auto-fit do terminal ao redimensionar janela
- FitAddon do xterm.js
- Recalcula colunas/linhas automaticamente

### 🎨 Cores ANSI
- Suporte completo a códigos ANSI
- Funciona com htop, vim, nano, tail -f
- Cores de erro, warning, info
- Cursor blink configurável

---

## 📁 Estrutura de Arquivos

```
AdminToolsSshTerminal/
├── manifest.json                  ← Submódulo de Ferramentas Administrativas
├── Module.php                     ← Verificação de dependência e permissões
├── README.md                      ← Este arquivo
├── CHANGELOG.md                   ← Histórico de mudanças
│
├── views/
│   └── admintools.ssh.terminal.php    ← Terminal SSH web com xterm.js
│
├── actions/
│   ├── SshTerminalAction.php      ← Terminal principal
│   ├── SshTerminalApiAction.php   ← API do terminal (list/save/delete servers)
│   ├── SshTerminalService.php     ← Serviço de gestão de sessões
│   └── SshServerStorage.php       ← CRUD de servidores salvos
│
├── assets/
│   ├── vendor/
│   │   └── xterm/                 ← Bibliotecas xterm.js
│   │       ├── xterm.js           ← Core do terminal (488KB)
│   │       ├── xterm.css          ← Estilos do terminal
│   │       ├── addon-fit.js       ← Auto-fit ao container
│   │       └── LICENSE            ← Licença MIT
│   ├── css/
│   │   └── terminal.css           ← Estilos completos com temas
│   └── js/
│       └── terminal.js            ← Frontend com xterm.js
│
├── bin/
│   └── ssh_worker.php             ← Worker CLI SSH
│
├── scripts/                       ← Scripts de instalação do pré-requisito PHP CLI
│   ├── install-php-cli.sh         ← Instalador multi-distro (Alpine, Debian/Ubuntu, RHEL, SUSE)
│   ├── install-in-docker.sh       ← Helper para instalar no container Docker do Zabbix Frontend
│   └── Dockerfile.frontend-example ← Exemplo para embutir PHP CLI permanentemente na imagem Docker
│
├── data/
│   └── .gitignore                 ← Ignora JSONs de runtime (servidores salvos, known_hosts, audit)
│
└── lib/                           ← Bibliotecas SSH (phpseclib3 embarcada)
```

---

## 🔧 Instalação e Pré-requisito Obrigatório (PHP CLI)

> ⚠️ **Pré-requisito Obrigatório — PHP CLI:**
> Para estabelecer conexões SSH, este módulo inicia o worker em segundo plano `bin/ssh_worker.php` usando o executável **PHP CLI** (`php` / `php85` / `php84` / `php83`) no **servidor ou container do Zabbix Frontend**.
> Imagens Docker oficiais do Zabbix (ex.: `zabbix/zabbix-web-nginx-pgsql:latest` baseada em Alpine) vêm apenas com `php-fpm` e **não trazem o PHP CLI instalado por padrão**.
> Caso o módulo seja habilitado sem o PHP CLI presente, um **banner de alerta** é exibido automaticamente na tela do Terminal SSH com diagnóstico do ambiente, botão de tentativa automática (para Super Admins) e o comando exato para instalação.

### Instalação Automática com os Scripts Inclusos

#### Opção 1 — Zabbix Frontend em Container Docker (recomendado)
Execute no host Docker:
```bash
sh /caminho/para/AdminToolsSshTerminal/scripts/install-in-docker.sh zbx-front
```
*(Se omitir o nome do container, o script tenta detectar automaticamente o container `zabbix-web` em execução.)*

Para manter o PHP CLI permanentemente mesmo ao recriar o container, utilize o exemplo [scripts/Dockerfile.frontend-example](scripts/Dockerfile.frontend-example).

#### Opção 2 — Servidor Linux tradicional (bare-metal / VM)
Execute no servidor onde roda o Zabbix Frontend:
```bash
sudo sh /usr/share/zabbix/modules/AdminToolsSshTerminal/scripts/install-php-cli.sh
```
O script detecta automaticamente a distribuição (**Alpine**, **Debian/Ubuntu**, **RHEL/Rocky/AlmaLinux/CentOS/Fedora**, **SUSE/openSUSE**) e instala o pacote PHP CLI correspondente.

#### Opção 3 — Instalação manual por sistema operacional
- **Alpine / Docker (Zabbix 8.0 / PHP 8.5):** `docker exec -u 0 zbx-front apk add --no-cache php85`
- **Debian / Ubuntu:** `sudo apt-get update && sudo apt-get install -y php-cli`
- **RHEL / Rocky / AlmaLinux:** `sudo dnf install -y php-cli`
- **openSUSE / SLES:** `sudo zypper install -y php-cli`

#### Opção 4 — Pela própria interface do Zabbix (Super Admin)
Se o módulo for aberto sem PHP CLI instalado, um alerta amarelo aparece automaticamente no topo da página com:
- Botão **⚙️ Tentar instalar automaticamente** (executa `scripts/install-php-cli.sh` quando o usuário do servidor web tem permissão; caso contrário, orienta claramente o administrador com o comando exato para rodar no terminal).
- Botão **🔄 Verificar novamente** para validar logo após a instalação.

### Pré-requisito de Dependência
- Módulo núcleo **Ferramentas Administrativas** (`AdminTools`) habilitado (controla visibilidade do menu, permissões granulares por usuário `ssh_terminal = write`, host/porta/timeout padrão e auditoria centralizada).

### Passos de Ativação

1. **Instalar PHP CLI** (se ainda não instalado — use os scripts acima).
2. **Habilitar os módulos** em **Administration → General → Modules**:
   - Habilitar **Ferramentas Administrativas** (`AdminTools`, módulo núcleo)
   - Habilitar **Ferramentas Administrativas - Terminal SSH**
3. **Configurar permissões** em **Ferramentas Administrativas → Configurações** (conceder permissão `write` em **Terminal SSH** apenas aos usuários/papéis desejados).
4. **Acessar**: o item **Ferramentas Administrativas → Terminal SSH** aparecerá somente para os usuários autorizados.

---

## 🆕 Novidades na Versão 2.0.0

| Funcionalidade | Descrição |
|---|---|
| 📚 **Meus Servidores Salvos** | CRUD completo de servidores por usuário |
| 💻 **xterm.js Completo** | Emulação de terminal com fit addon e scrollback |
| 🎨 **Temas Zabbix** | Auto-detect Claro/Escuro/Azul |
| 📋 **Paste/Clipboard** | Colar texto no terminal |
| 🔄 **Resize Dinâmico** | Auto-fit do terminal |
| 🎨 **Cores ANSI** | Suporte a htop, vim, nano, tail -f |
| 🔢 **5 Sessões** | Limite aumentado de 3 para 5 |
| 🖥️ **UI Moderna** | Cards de servidores, badges, botões estilizados |

---

## 🔒 Segurança

| Aspecto | Implementação |
|--------|---|
| Permissões | Baseado em roles do AdminTools |
| Níveis | write (editor/admin apenas) |
| Sessões | Máx **5** por usuário (aumentado de 3) |
| Timeout | Configurável (1-1440 min) |
| Socket | Unix socket privado (0700) |
| Known Hosts | Arquivo JSON dedicado |
| Audit | Registro de todas as sessões |
| CSRF | Token de segurança |
| Isolamento | Servidores salvos por usuário |
| Senhas | Não expostas em logs ou respostas API |

---

## ✅ Compatibilidade

- **Zabbix**: 8.0+ ✅
- **PHP**: 8.0+ com SSH/PCNTL ✅
- **Linux**: Necessário para `/proc/net/route` ✅
- **Docker**: Suporte a container detection ✅
- **Dependência**: AdminTools ✅
- **xterm.js**: v5.x (incluído nos assets) ✅

---

**Versão**: 2.4.0 | **Status**: ✅ Pronto para Produção | **Zabbix**: 8.0+ | **Autor**: Alessandro Da Costa Santos

---

## 🛡️ Segurança & Persistência

Armazena servidores salvos (**sem senhas**) na tabela **`admin_tools_ssh_saved_servers`**, fingerprints TOFU em **`admin_tools_ssh_known_hosts`** e auditoria de sessões em **`admin_tools_audit`** no banco dedicado **`modules_<ZABBIX_DB>`**.

- **Protocolo de Segurança deste módulo:** [`SECURITY_PROTOCOL.md`](SECURITY_PROTOCOL.md)
- **Protocolo Global e Schema do Banco Dedicado:** [`../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md`](../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md) | [`../AdminTools/database/schema_modules_db.sql`](../AdminTools/database/schema_modules_db.sql)
