# 🤖 AI Assistant (MCP) - Módulo para Zabbix

> Assistente de Inteligência Artificial com chat flutuante, MCP Server e integração de LLMs

![Status](https://img.shields.io/badge/Status-Pronto%20para%20Produção-brightgreen)
![Versão](https://img.shields.io/badge/Versão-2.7.0-blue)
![Zabbix](https://img.shields.io/badge/Zabbix-8.0-blue)
![PHP](https://img.shields.io/badge/PHP-8.0%2B-blue)

---

## 📌 Sobre este Módulo

Este é um módulo Zabbix que integra um **Assistente de Inteligência Artificial** com chat flutuante, conectado ao **Zabbix MCP Server** para consulta de dados em tempo real. Permite:

- 💬 **Chat flutuante** integrado à interface do Zabbix
- 🔌 **MCP Server** — consulta de problemas, hosts, triggers, itens e métricas em tempo real
- 🧠 **LLM Integration** — suporte a múltiplos provedores (Claude, Qwen, GPT, Ollama, etc.)
- ⚡ **Consultas rápidas** — botões de ação para problemas ativos, hosts e triggers
- 🎨 **Interface moderna** — widget com tema escuro, animações e Markdown
- 📊 **Respostas formatadas** — tabelas Markdown com severidade e horários
- 🔄 **Histórico de conversa** — persistido na sessão do navegador
- 🪟 **Janela redimensionável** — drag-to-resize e maximize/minimize
- ⚙️ **Configuração completa** — painel de settings com teste de conexão

---

## 🚀 Quick Start (3 minutos)

> ⚠️ **Pré-requisito**: Você precisa ter um **MCP Server** configurado e acessível.
> Consulte o [TUTORIAL_MCP_SETUP.md](TUTORIAL_MCP_SETUP.md) para instruções detalhadas.

1. **Configurar MCP Server** — Consulte o tutorial acima
2. **Copiar arquivos** para o diretório de módulos do Zabbix
3. **Acessar Configurações** — Menu lateral > AI Assistant > Configurações
4. **Preencher credenciais** — URL e token do MCP Server + API da IA (opcional)
5. **Testar conexão** — Botões "Testar Conexão com a IA" e "Testar Conexão MCP"
6. **Usar o chat** — Clique no ícone flutuante no canto inferior direito

---

## ✨ Principais Características

### 🤖 Chat Flutuante
- Widget fixo no canto da tela (configurável: bottom-right ou bottom-left)
- Abre/fecha com animação suave
- Histórico de conversa salvo no sessionStorage
- Indicador de digitação (typing indicator)
- Renderização de Markdown (tabelas, negrito, código, headers)

### ⚡ Consultas Rápidas (Quick Chips)
- **⚠️ Problemas ativos** — Consulta `problem_get` via MCP
- **🖥️ Hosts** — Consulta `host_get` via MCP
- **⚡ Triggers** — Consulta `trigger_get` via MCP
- **💡 Ajuda** — O que o assistente pode fazer

### 🪟 Janela Redimensionável
- **Drag-to-resize livre** — Arraste o canto superior esquerdo (ou direito, se posicionado à esquerda) ou as bordas superior e lateral para redimensionar largura e altura
- **Botão Expandir / Restaurar** — Botão no cabeçalho (ou duplo clique no cabeçalho) para expandir a janela e visualizar tabelas largas com conforto
- **Persistência automática** — O tamanho preferido é salvo automaticamente no `localStorage` do navegador

### 🔌 Configuração Portátil (Credenciais em Branco)
- O módulo é distribuído sem URLs ou tokens pré-configurados (`data/config.example.json`)
- Inclui o servidor MCP pronto para Zabbix 8.0 em `mcp-server/` e o guia completo em [TUTORIAL_MCP_SETUP.md](TUTORIAL_MCP_SETUP.md)

### 🧠 Integração com LLMs
- **Provedores suportados**: IA Interna, MCP Server, OpenAI/Azure, Ollama, Anthropic, Custom
- **Modelos pré-configurados**: Claude Sonnet 4.6, Qwen3.6 35B, Claude Haiku 4.5, Claude Opus 4.8, DeepSeek V4 Pro, GPT 5.5, Llama 3.3, GPT-4o
- **System Prompt customizável** — defina a persona e diretrizes do assistente
- **Temperatura e max_tokens** — controle de criatividade e tamanho da resposta

### 🔌 MCP Server Integration (14 ferramentas — 9 básicas + 5 avançadas)
- Consulta automática de dados do Zabbix via JSON-RPC 2.0
- **Ferramentas básicas (sempre disponíveis em modo leitura)**: `problem_get`, `host_get`, `trigger_get`, `template_get`, `hostgroup_get`, `templategroup_get`, `item_get`, `graph_get`, `zabbix_overview`
- **Ações diretas na interface do Zabbix (v2.5.0)**:
  - **Gráficos de um host**: identifica quantos gráficos existem via `graph_get`; se houver 1, abre direto em `Monitoring → Hosts → Graphs`; se houver mais de 1, apresenta botões interativos (com filtro rápido) e abre a tela do Zabbix no gráfico escolhido (inclusive com período de tempo).
  - **Problemas filtrados no Zabbix**: navega automaticamente para `Monitoring → Problems` (`problem.view`) aplicando filtro de **Host**, **Período** (`now-15m`, `now-1h`, `now-6h`, `now-24h`, `now-7d`, `now-30d`, etc.), **Severidade** e **ACK** diretamente nos controles nativos do Zabbix 8.0.
  - **Últimos Dados (`Latest data`)**: abre `latest.view` filtrado no host solicitado.
  - **Modo de Exibição configurável (`both` / `chat` / `page`)**: padrão **Chat + Página** (mostra a tabela completa no chat **e** direciona a página do Zabbix); o padrão global fica em **Configurações → Widget & Exibição** e usuários de **Nível 1+** podem alternar rapidamente na barra superior do chat (preferência mantida apenas no navegador, sem escrita em disco no servidor). Consulte o [Protocolo de Segurança](../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md).
- **Ferramentas avançadas (desbloqueadas somente quando os Níveis de Interação da IA estão ativos)**:
  - `history_get` e `event_get` — histórico recente de métricas e recorrência de eventos (**Nível 1+**)
  - `event_acknowledge` — grava diagnóstico como comentário e/ou reconhece (ACK) o evento no Zabbix (**Nível 1+**)
  - `script_list` e `script_execute` — lista e executa Zabbix Global Scripts estritamente filtrados pela **Whitelist** (**Nível 2+**)
- **Webhook Nativo 24/7 (`POST /webhook/alert` e `GET /webhook/alerts`)** — recebe alertas diretamente das Trigger Actions do Zabbix mesmo sem navegador aberto (**Nível 3**)

### 🛡️ Níveis de Interação da IA & Tratamento Proativo de Alertas (v2.4.0)

> ⚠️ **Desativado por padrão (Segurança primeiro):**
> A evolução do MCP e os recursos proativos (`enable_ai_levels`) vêm **desativados por padrão**. Enquanto não forem habilitados, a IA responde **apenas às consultas básicas somente leitura do MCP**. Somente depois que um **Super Admin** habilitar os níveis e atribuir usuários/grupos é que os comandos avançados passam a funcionar.

> 🔐 **Visibilidade restrita das configurações avançadas:**
> A seção de **Níveis de Interação da IA, Watchlist e Webhook 24/7** dentro de **AI Assistant → Configurações** é exibida e editável **exclusivamente** para usuários que possuem a **Role `Super Admin`** (`USER_TYPE_SUPER_ADMIN`) **E** pertencem ao **grupo Super Admin** (`Zabbix administrators` / grupo admin configurado em *Ferramentas Administrativas*). Os demais administradores visualizam apenas as configurações padrão de LLM, MCP e Widget.

#### Matriz de 3 Níveis de Interação (Usuários & Grupos + botão *Saiba mais...*)

| Nível | Escopo | O que libera | Guardrails |
|---|---|---|---|
| **Padrão (Nível 0)** | Todos (quando desativado ou sem nível atribuído) | Apenas as 8 ferramentas básicas somente leitura do MCP (`problem_get`, `host_get`, `trigger_get`, `template_get`, `hostgroup_get`, `templategroup_get`, `item_get`, `zabbix_overview`). | Nenhuma escrita ou execução remota. |
| **Nível 1 de interação da IA** | Diagnóstico, Watchlist & Aviso *(Mais Seguro)* | **Watchlist Proativa** com badge visual no balão da IA (por hosts, tags e severidade mínima); diagnóstico aprofundado (`history_get`, `event_get`); gravação de comentário/ACK diretamente no evento do Zabbix (`event_acknowledge`). | **Não executa scripts** nem comandos remotos nos hosts. |
| **Nível 2 de interação da IA** | Remediação Assistida *(Aprovação Humana em 1 Clique)* | Tudo do Nível 1 + listagem de Zabbix Global Scripts (`script_list`) e execução assistida (`script_execute`) mediante **confirmação humana explícita** no chat, com registro automático em auditoria e comentário no evento. | Apenas Global Scripts listados na **Whitelist** (`allowed_scripts`). Nunca executa shell arbitrário. |
| **Nível 3 de interação da IA** | Auto-remediação Controlada & Webhook 24/7 | Tudo dos Níveis 1 e 2 + visualização do histórico e auditoria do **Webhook 24/7** (`alertas webhook` / `auditoria ia`) + suporte à auto-remediação controlada via Trigger Action (`POST /webhook/alert`) com `WEBHOOK_WHITELIST` no container `zabbix-mcp`. | Cooldown/deduplicação por `eventid`, Whitelist estrita (desativada por padrão em `WEBHOOK_ENABLE_AUTOREMEDIATION=false`) e auditoria completa. |

#### Duas Arquiteturas Complementares Implementadas
1. **Opção A — Webhook Nativo 24/7 (Backend / Trigger Actions do Zabbix):**
   - Funciona 24 horas por dia mesmo sem ninguém com o Zabbix aberto no navegador.
   - O Zabbix Server dispara um Media Type Webhook para `POST http://zabbix-mcp:8443/webhook/alert` (autenticado com `Authorization: Bearer ***REDACTED***
   - O `zabbix-mcp` aplica cooldown por `eventid`, enriquece o alerta via Zabbix API, gera diagnóstico (LLM ou estruturado), comenta no evento (`event_acknowledge`) e — se estritamente autorizado na `WEBHOOK_WHITELIST` com `WEBHOOK_ENABLE_AUTOREMEDIATION=true` — executa o Global Script homologado.
   - Veja o script completo do Media Type e Trigger Action em [TUTORIAL_MCP_SETUP.md](TUTORIAL_MCP_SETUP.md).
2. **Opção B — Watchlist Proativa no Hub do Zabbix (Frontend / Chat Flutuante):**
   - Ativada quando `enable_ai_levels = true` e `watchlist_enabled = true` (para usuários com Nível 1+).
   - Monitora alertas conforme filtros de **Hosts** (suporta curinga `*`), **Tags** (`chave:valor`) e **Severidade Mínima**.
   - Acende um **badge vermelho** com a contagem no botão flutuante da IA e exibe uma barra expansível de alertas com botões de 1 clique: **🔍 Diagnosticar**, **💬 Comentar** e **⚡ Remediação** (Nível 2+, com confirmação humana obrigatória).

### ⚙️ Painel de Configurações
- Seções padrão (todos os Zabbix Admins): MCP Server, LLM (opcional) e Widget Flutuante
- Seção avançada (exclusiva **Super Admin + Grupo Super Admin**): Toggle de ativação dos Níveis (desativado por padrão), matriz de 3 níveis com seletores nativos de **Usuários** e **Grupos**, botões **Select**, **Limpar** e **Saiba mais...** (modal explicativo), Watchlist Proativa, Whitelist de Global Scripts e Cooldown do Webhook 24/7
- Teste de conexão com IA e teste de conexão com MCP Server em tempo real
- Salva configurações e auditoria exclusivamente no banco PostgreSQL dedicado **`modules_<ZABBIX_DB>`** (`ai_assistant_config` e `ai_assistant_audit`), **sem escrita em disco no DocumentRoot** (veja [SECURITY_PROTOCOL.md](SECURITY_PROTOCOL.md))

---

## 📚 Documentação

| Documento / Seção | Descrição |
|---|---|
| **[🛡️ SECURITY_PROTOCOL.md](SECURITY_PROTOCOL.md)** | **Protocolo de Segurança do Módulo**: banco dedicado `modules_<db>`, RBAC, validações e roadmap de hardening |
| **[❓ FAQ.md](FAQ.md)** | **Perguntas e Respostas completas**: níveis 0–3, MCP vs. LLM, banco dedicado, criptografia, segurança dos dados e roadmap |
| **[📘 TUTORIAL_MCP_SETUP.md](TUTORIAL_MCP_SETUP.md)** | Passo a passo para subir o `zabbix-mcp` (Docker/Python) e configurar o Webhook 24/7 no Zabbix 8.0 |
| **[📝 CHANGELOG.md](CHANGELOG.md)** | Histórico detalhado de versões e melhorias |
| [📁 Estrutura de Arquivos](#-estrutura-de-arquivos) | Organização do módulo |
| [⚙️ Configuração](#%EF%B8%8F-configuração) | Como configurar o módulo |
| [🔧 Instalação](#-instalação) | Passos para instalar |
| [🔄 Fluxo de Funcionamento](#-fluxo-de-funcionamento) | Arquitetura e fluxo de dados |
| [🧪 Verificar Instalação](#-verificar-instalação) | Testes e validação |
| [💡 Uso](#-uso) | Como usar o chat |
| [🔒 Segurança](#-segurança) | Aspectos de segurança |
| [🎯 Casos de Uso](#-casos-de-uso) | Exemplos práticos |
| [✅ Compatibilidade](#-compatibilidade) | Requisitos do sistema |

---

## 📁 Estrutura de Arquivos

```
AiAssistant/
├── README.md                      ← Você está aqui (documentação do módulo)
├── FAQ.md                         ← Perguntas Frequentes (níveis, LLM+MCP, segurança, criptografia e roadmap)
├── CHANGELOG.md                   ← Histórico de versões
├── TUTORIAL_MCP_SETUP.md          ← Tutorial completo para subir o MCP Server e Webhook 24/7
├── Module.php                     ← Inicialização do módulo e menu principal
├── manifest.json                  ← Configuração do módulo (ID, ações, assets)
│
├── mcp-server/                    ← Servidor MCP pronto para Zabbix 8.0 (Docker / Python)
│   ├── mcp_server.py              ← Servidor MCP JSON-RPC 2.0 + REST (13 ferramentas) + Webhook 24/7
│   ├── Dockerfile                 ← Imagem Python 3.11-slim
│   ├── docker-compose.mcp.yml     ← Compose pronto para conectar à rede do Zabbix
│   └── .env.example               ← Template de variáveis de ambiente (MCP + Webhook 24/7)
│
├── actions/                       ← Controllers e Helpers (7 arquivos)
│   ├── AccessControlHelper.php    ← Controle Super Admin + Grupo e cálculo dos Níveis 1/2/3 da IA
│   ├── AlertsAction.php           ← Watchlist proativa, diagnóstico, comentário/ACK, scripts Whitelist e Webhook
│   ├── ConfigHelper.php           ← Gerenciamento de configurações (defaults seguros e níveis desativados)
│   ├── SettingsAction.php         ← Renderiza página de configurações (seção avançada só para Super Admin + Grupo)
│   ├── SettingsSaveAction.php     ← Salva configurações via AJAX com guarda server-side de Super Admin
│   ├── StatusAction.php           ← Testa conexão com IA/MCP e expõe nível efetivo + Watchlist ao widget
│   └── ChatAction.php             ← Processa mensagens do chat com bloqueio/desbloqueio por nível da IA
│
├── views/                         ← Views (1 arquivo)
│   └── ai.assistant.settings.php  ← Formulário de configurações + matriz 3 níveis (Super Admin) + modal Saiba mais
│
├── assets/
│   ├── js/
│   │   └── ai-chat.js             ← Widget flutuante (resize, Markdown, MCP status, Watchlist, badge e ações 1-clique)
│   └── css/
│       └── ai-chat.css            ← Estilos do widget (tema escuro, resize, badge e barra proativa de alertas)
│
└── data/
    ├── config.example.json        ← Template em branco com níveis desativados (versionado)
    ├── config.json                ← Configurações locais do ambiente (ignorado no Git)
    └── ai_audit.json              ← Log local de auditoria de ações da IA (ignorado no Git)
```

---

## ⚙️ Configuração

### 1. Provedor de IA (Provider)

Selecione o provedor em **AI Assistant > Configurações > Provedor da IA**:

| Provedor | Descrição |
|----------|-----------|
| **IA Interna** | Endpoint corporativo (intra.rs.gov.br) — padrão |
| **MCP Server** | Zabbix MCP nativo sem LLM externa |
| **OpenAI** | OpenAI / Azure OpenAI |
| **Ollama** | LLM local / on-premise |
| **Anthropic** | Anthropic Claude oficial |
| **Custom** | API REST customizada |

### 2. URL da API da IA

Endpoint do modelo de linguagem. Exemplo:
```
https://pia-playground-api.intra.rs.gov.br/continue/v1/chat/completions
```

### 3. Token de API da IA

Chave de autenticação para acesso ao modelo LLM.

### 4. Modelo da IA

Modelo a ser utilizado. Opções pré-definidas:
- `us.anthropic.claude-sonnet-4-6` — Recomendado (padrão corporativo)
- `qwen3.6-27b` — Qwen3.6 35B (OCI)
- `us.anthropic.claude-haiku-4-5-20251001-v1:0` — Rápido
- `claude-opus-4-8` — Alta capacidade
- `DeepSeek-V4-Pro` — DeepSeek
- `gpt-5.5` — OpenAI
- `llama3.3` — Ollama
- `gpt-4o` — OpenAI

### 5. Prompt do Sistema

Persona e diretrizes do assistente. O prompt padrão configura o assistente para:
- Conversar em português (pt-BR) de forma técnica e objetiva
- Utilizar ferramentas do MCP Server para consultar dados do Zabbix
- Apresentar dados em tabelas Markdown organizadas
- Apontar causa raiz e sugerir passos de remediação

### 6. Temperatura e Máximo de Tokens

- **Temperatura** (0.0–1.0): Controle de criatividade. Padrão: `0.2` (mais determinístico)
- **Máximo de Tokens** (100–16384): Tamanho máximo da resposta. Padrão: `4096`

### 7. MCP Server

- **URL do MCP Server**: Endpoint do servidor MCP — inicia em branco por segurança (exemplo em Docker: `http://zabbix-mcp:8443/mcp`)
- **Token da API MCP**: Bearer token (`MCP_TOKEN`) para autenticação
- **Consultas MCP Automáticas**: Permite que o assistente consulte dados em tempo real no Zabbix

### 8. Widget Flutuante

- **Título do Widget**: Nome exibido no chat (padrão: `AI Assistant`)
- **Posição do Balão**: `bottom-right` ou `bottom-left`
- **Abertura Padrão**: Se o chat abre automaticamente ao carregar a página

---

## 🔧 Instalação

### Pré-requisitos
- Zabbix 7.4+
- PHP 7.4+
- Acesso de administrador ao Zabbix
- MCP Server configurado e acessível
- API Key de um provedor LLM (opcional, mas recomendado)

### Passos

1. **Copiar Arquivos**
   ```bash
   # Copie a pasta AiAssistant para o diretório de módulos do Zabbix
   cp -r AiAssistant /usr/share/zabbix/ui/modules/SEU_NAMESPACE/
   ```

2. **Configurar Permissões**
   ```bash
   sudo chmod 755 /usr/share/zabbix/ui/modules/SEU_NAMESPACE/AiAssistant/
   sudo chmod 644 /usr/share/zabbix/ui/modules/SEU_NAMESPACE/AiAssistant/actions/*.php
   sudo chmod 644 /usr/share/zabbix/ui/modules/SEU_NAMESPACE/AiAssistant/views/*.php
   sudo chmod 644 /usr/share/zabbix/ui/modules/SEU_NAMESPACE/AiAssistant/assets/js/*.js
   sudo chmod 644 /usr/share/zabbix/ui/modules/SEU_NAMESPACE/AiAssistant/assets/css/*.js
   sudo chmod 755 /usr/share/zabbix/ui/modules/SEU_NAMESPACE/AiAssistant/data/
   ```

3. **Verificar Módulo Carregado**
   ```bash
   # Acesse o Zabbix como administrador
   # O menu "AI Assistant" deve aparecer antes de "Administration"
   ```

4. **Configurar Credenciais**
   - Acesse **AI Assistant > Configurações** no menu lateral
   - Preencha URL e token do MCP Server
   - Preencha URL e token da API da IA
   - Clique em **Testar Conexão com a IA** e **Testar Conexão MCP**
   - Clique em **Salvar Configurações**

5. **Testar**
   - Clique no ícone flutuante (🤖) no canto inferior direito
   - Envie uma mensagem ou use os quick chips
   - Verifique o console do navegador (F12) para logs de debug

---

## 🔄 Fluxo de Funcionamento

```
┌─────────────────────────────────┐
│  Usuário abre Zabbix            │
│  Widget flutuante aparece       │
└────────────────┬────────────────┘
                 │
                 ▼
┌─────────────────────────────────┐
│  Usuário clica no widget 🤖     │
│  Chat abre com welcome message  │
└────────────────┬────────────────┘
                 │
                 ▼
┌─────────────────────────────────┐
│  Usuário envia mensagem         │
│  JS: sendUserMessage(text)      │
└────────────────┬────────────────┘
                 │
                 ▼
┌─────────────────────────────────┐
│  AJAX POST → zabbix.php         │
│  action=ai.assistant.chat       │
│  { prompt, history }            │
└────────────────┬────────────────┘
                 │
                 ▼
┌─────────────────────────────────┐
│  ChatAction.php                 │
│  1. Coleta estatísticas do env. │
│  2. Detecta intenção do prompt  │
│  3. Consulta MCP Server (se     │
│     enable_mcp_tools = true)    │
└────────────────┬────────────────┘
                 │
                 ▼
┌─────────────────────────────────┐
│  MCP Server (JSON-RPC)          │
│  tools/call → problem_get,      │
│  host_get, trigger_get, etc.    │
└────────────────┬────────────────┘
                 │
                 ▼
┌─────────────────────────────────┐
│  Contexto MCP montado           │
│  Enviado para LLM API           │
│  { prompt, history, mcpContext }│
└────────────────┬────────────────┘
                 │
                 ▼
┌─────────────────────────────────┐
│  LLM API (Claude/Qwen/GPT/etc)  │
│  Gera resposta em linguagem     │
│  natural com dados do Zabbix    │
└────────────────┬────────────────┘
                 │
                 ▼
┌─────────────────────────────────┐
│  Resposta retornada ao chat     │
│  Renderizada com Markdown       │
│  Tabela, negrito, código, etc.  │
└─────────────────────────────────┘
```

### Fluxo de Consulta MCP (sem LLM)

```
┌─────────────────────────────┐
│  Prompt contém keyword      │
│  "problema", "host", etc.   │
└────────────────┬────────────┘
                 │
                 ▼
┌─────────────────────────────┐
│  ChatAction detecta keyword │
│  e chama callMcpTool()      │
└────────────────┬────────────┘
                 │
                 ▼
┌─────────────────────────────┐
│  JSON-RPC → MCP Server      │
│  tools/call + tool name     │
└────────────────┬────────────┘
                 │
                 ▼
┌─────────────────────────────┐
│  Dados retornados           │
│  formatNativeMcpResponse()  │
│  Formata em Markdown table  │
└────────────────┬────────────┘
                 │
                 ▼
┌─────────────────────────────┐
│  ✅ Resposta formatada      │
│  sem necessidade de LLM     │
└─────────────────────────────┘
```

---

## 🧪 Verificar Instalação

### Via Menu Zabbix
```
Menu Principal > AI Assistant > Configurações
Deve abrir a página de configurações sem erros
```

### Via Teste de Conexão
```
1. Acesse AI Assistant > Configurações
2. Clique "Testar Conexão com a IA"
   → Esperado: ✅ Conexão com a IA estabelecida com sucesso!
3. Clique "Testar Conexão MCP"
   → Esperado: ✅ MCP Server conectado (X ferramentas)
```

### Via Console JavaScript
```
F12 > Console
Procure por: ZabbixAiChatInitialized = true
```

### Via Arquivo de Configuração
```bash
cat /usr/share/zabbix/ui/modules/SEU_NAMESPACE/AiAssistant/data/config.json
# Deve conter as configurações salvas
```

Tudo funcionando? ✅ Pronto!

---

## 💡 Uso

### Para Operadores

```
Clique no ícone 🤖 (canto inferior direito)
├─ Use os quick chips para consultas rápidas
│  ├─ ⚠️ Problemas ativos
│  ├─ 🖥️ Hosts
│  ├─ ⚡ Triggers
│  └─ 💡 Ajuda
├─ Digite perguntas sobre a infraestrutura
│  ├─ "Quais são os problemas ativos?"
│  ├─ "Liste os hosts com disco cheio"
│  ├─ "Mostre os triggers críticos"
│  └─ "O que aconteceu com o servidor X?"
└─ Use a engrenagem ⚙ para configurações
```

### Para Administradores

```
AI Assistant > Configurações
├─ Selecione o provedor de IA
├─ Configure URL e token da API
├─ Escolha o modelo (ou digite um custom)
├─ Ajuste system prompt se necessário
├─ Configure MCP Server (URL + token)
├─ Teste as conexões
└─ Salve as configurações
```

---

## 🔒 Segurança

> Consulte o protocolo completo e atualizado deste módulo em **[`SECURITY_PROTOCOL.md`](SECURITY_PROTOCOL.md)** e o plano global em **[`../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md`](../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md)**.

| Aspecto | Implementação |
|--------|---|
| **Acesso ao Menu e Settings** | Apenas usuários `USER_TYPE_ZABBIX_ADMIN`+; abas de Níveis/Watchlist/Webhook restritas a **Super Admin + Grupo Super Admin** |
| **Acesso ao Chat** | Usuários autenticados (`isLoggedIn`); Nível 0 (somente leitura) por padrão |
| **Persistência (Zero Escrita em Disco)** | Banco PostgreSQL dedicado **`modules_<ZABBIX_DB>`** (`ai_assistant_config`, `ai_assistant_audit`, `ai_assistant_user_preferences`) via `pg_query_params` — nunca escreve no DocumentRoot nem no banco nativo do Zabbix |
| **Tokens MCP / LLM** | Armazenados no PostgreSQL dedicado (`ai_assistant_config`), nunca expostos ao navegador (`ai-chat.js`) |
| **Histórico do Chat** | Armazenado apenas no `sessionStorage` (apagado ao fechar a aba) |
| **Execução Remota** | Somente Zabbix Global Scripts na Whitelist (Nível 2 com aprovação humana / Nível 3 com `WEBHOOK_WHITELIST` desativada por padrão) |

---

## 🎯 Casos de Uso

### 1. Consulta de Problemas Ativos
```
Operador abre chat → Clica "⚠️ Problemas ativos"
→ AI consulta MCP Server → Retorna tabela com:
  - ID do problema
  - Gravidade (com emoji: 🔴 Alta, 🟡 Aviso, etc.)
  - Descrição
  - Horário de ocorrência
```

### 2. Diagnóstico de Host
```
Operador digita: "O que aconteceu com o servidor WEB-PROD-01?"
→ AI detecta keyword "servidor" → Consulta host_get
→ Contexto enviado para LLM → Resposta com:
  - Status do host
  - Triggers ativos
  - Histórico recente
  - Sugestões de troubleshooting
```

### 3. Relatório de Triggers
```
Operador digita: "Mostre os triggers críticos"
→ AI detecta keyword "trigger" → Consulta trigger_get
→ Formata resposta em tabela Markdown:
  - Trigger ID
  - Host associado
  - Descrição
  - Severidade
  - Estado (PROBLEM/OK)
```

### 4. Troubleshooting com IA
```
Operador relata: "O banco de dados MySQL está lento"
→ AI analisa contexto do Zabbix
→ Consulta triggers relacionadas a MySQL
→ Aponta causa raiz provável
→ Sugere passos práticos de remediação
```

### 5. Consulta de Templates
```
Operador digita: "Quais templates estão cadastrados?"
→ AI consulta template_get via MCP
→ Retorna lista com:
  - Nome do template
  - Vendor
  - Quantidade de triggers
```

---

## 📞 Suporte

**Configuração**:
- Painel de configurações: `AI Assistant > Configurações`
- Teste de conexão: Botões "Testar Conexão com a IA" e "Testar Conexão MCP"

**Debug**:
```javascript
// Console do navegador (F12)
console.log(window.ZabbixAiChat);
// API pública:
window.ZabbixAiChat.updateTitle('Novo Título');
```

**Arquivo de Config**:
```bash
cat /usr/share/zabbix/ui/modules/SEU_NAMESPACE/AiAssistant/data/config.json
```

---

## ✅ Compatibilidade

- **Zabbix**: 7.4+ ✅
- **PHP**: 7.4+ ✅
- **Navegadores**: Chrome, Firefox, Safari, Edge (moderno) ✅
- **MCP Server**: JSON-RPC 2.0 ✅
- **LLM APIs**: OpenAI-compatible (Claude, Qwen, GPT, etc.) ✅

---

## 📈 Status

| Item | Status |
|------|--------|
| Chat Flutuante | ✅ Completo |
| MCP Integration | ✅ Completo |
| LLM Integration | ✅ Completo |
| Painel de Configurações | ✅ Completo |
| Teste de Conexão | ✅ Completo |
| Markdown Rendering | ✅ Completo |
| Quick Chips | ✅ Completo |
| Histórico de Conversa | ✅ Completo |
| Múltiplos Provedores | ✅ Completo |
| **Pronto para Produção** | ✅ SIM |

---

## 🚀 Próximos Passos

1. **Instale** — Copie a pasta `AiAssistant` para o diretório de módulos do Zabbix
2. **Configure** — Acesse `AI Assistant > Configurações` e preencha as credenciais
3. **Teste** — Use os botões de teste de conexão
4. **Disfrute** — Clique no widget flutuante e comece a usar!

---

**Versão**: 2.4.0 | **Status**: ✅ Pronto para Produção | **Zabbix**: 8.0 | **Autor**: Alessandro Santos
