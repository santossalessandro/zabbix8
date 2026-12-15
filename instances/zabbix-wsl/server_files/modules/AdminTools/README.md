# 🎛️ Ferramentas Administrativas (AdminTools) | Módulo Zabbix 8.0

> Ferramentas Administrativas completa para gerenciamento, auditoria e controle do Zabbix

![Status](https://img.shields.io/badge/Status-Pronto%20para%20Produ%C3%A7%C3%A3o-brightgreen)
![Versão](https://img.shields.io/badge/Vers%C3%A3o-2.0.0-blue)
![Zabbix](https://img.shields.io/badge/Zabbix-8.0+-blue)

---

## 📌 Sobre este Módulo

**AdminTools** é o módulo núcleo (core) de Ferramentas Administrativas para Zabbix 8.0. Ele fornece:

- 🏠 **Dashboard central** com visão consolidada de todas as subferramentas
- ⚙️ **Configurações unificadas**: aprovações, permissões, badges, ordem de menu
- 🔔 **Sistema de badges**: contadores visuais em tempo real no menu
- 📋 **Service Layer**: ApprovalService, BadgeService, NotificationService, SolicitationService
- 🔗 **Submódulos dependentes**: 12 submódulos especializados habilitados via configuração

---

## 🚀 Quick Start

1. Copiar pasta `AdminTools/` para o diretório de módulos do Zabbix
2. Habilitar em `Administração > Geral > Módulos`
3. Configurar permissões e aprovações em `Ferramentas Administrativas > Configurações`
4. Habilitar submódulos conforme necessidade

---

## ✨ Principais Características

### 🏠 Home / Dashboard
- Visão geral de todas as ferramentas disponíveis
- Badges com contadores de pendências
- Acesso rápido a cada submódulo
- Permissões dinâmicas baseadas no role do usuário

### ⚙️ Configurações
- **Aprovações**: configurar usuários/grupos approvers, número de aprovações necessárias
- **Permissões**: granular por submódulo e nível (read/write/full)
- **Badges**: habilitar/desabilitar contadores por seção
- **Ordem de Menu**: reordenar seções e configurações
- **Safeguard**: dias de quarentena para hosts em homologação
- **SSH Terminal**: configurar host e porta do servidor SSH
- **Template Importer**: limite de templates por batch
- **Trigger Review**: threshold de sugestão
- **Logs**: limpar logs de auditoria e tags

### 🔔 Sistema de Badges
- Contadores visuais em tempo real no menu lateral
- Badges para: Discovery, Homologação, Trigger Review, Maps, Hosts, Templates, Audit, Notificações, Aprovações
- Cache com limpeza automática após ações
- Configuração individual por badge

### 📋 Service Layer

| Service | Responsabilidade |
|---------|-----------------|
| `ApprovalService` | Filas de aprovação, validação de approvers, queue management |
| `BadgeService` | Contadores, cache, acknowledge, clear |
| `NotificationService` | Mensagens entre usuários, leitura, exclusão |
| `SolicitationService` | Gerenciamento de solicitações |
| `HostTrashService` | Lixeira de hosts, restore, delete permanente |
| `TemplateTrashService` | Lixeira de templates |
| `AuditReconstructionService` | Reconstrução de logs de auditoria |
| `TablePreferencesAction` | Preferências de tabelas por usuário |

---

## 📁 Estrutura de Arquivos

```
AdminTools/
├── manifest.json                  ← Módulo núcleo (Ferramentas Administrativas)
├── Module.php                     ← Inicialização, menu, submódulos, badges
├── README.md                      ← Este arquivo
│
├── views/                         ← Views PHP
│   ├── admintools.home.php        ← Dashboard central
│   ├── admintools.settings.php    ← Configurações unificadas
│   └── admintools.host.edit.php   ← Popup de edição de host
│
├── actions/                       ← Controllers e Services
│   ├── HomeAction.php             ← Dashboard central
│   ├── SettingsAction.php         ← Configurações unificadas
│   ├── DeleteHostsAction.php      ← Exclusão em massa de hosts
│   ├── PopupHostEdit.php          ← Popup edição de host
│   ├── TablePreferencesAction.php ← Preferências de tabelas
│   │
│   ├── ApprovalService.php        ← Filas de aprovação
│   ├── BadgeService.php           ← Sistema de badges
│   ├── NotificationService.php    ← Mensagens entre usuários
│   ├── SolicitationService.php    ← Gerenciamento de solicitações
│   ├── HostTrashService.php       ← Lixeira de hosts
│   ├── TemplateTrashService.php   ← Lixeira de templates
│   ├── AuditReconstructionService.php ← Reconstrução de audit logs
│   └── TablePreferencesAction.php ← Preferências de tabelas
│
├── data/                          ← Dados persistentes
│   └── config.json                ← Configurações do módulo
│
├── assets/
│   ├── css/admintools-badges.css  ← Estilos dos badges
│   └── js/admintools-badges.js    ← Lógica dos badges
│
└── _backup/                       ← Versões anteriores (backup)
```

---

## 🔗 Submódulos Dependentes

O AdminTools gerencia os seguintes submódulos (cada um é um módulo Zabbix independente):

| Submódulo | Namespace | Descrição |
|-----------|-----------|-----------|
| Auditoria | `AdminToolsAudit` | Logs de auditoria e relatórios |
| Descoberta | `AdminToolsDiscovery` | Descoberta automática de hosts |
| Homologação | `AdminToolsHomologacao` | Hosts em quarentena/homologação |
| Hosts | `AdminToolsHosts` | Editor, Importador, Lixeira de hosts |
| Maps | `AdminToolsMaps` | Editor e Importador de mapas |
| Notificações | `AdminToolsNotifications` | Central de mensagens |
| Servidor Admin | `AdminToolsServerAdmin` | Health, Config, HA Cluster |
| Solicitações | `AdminToolsRequests` | Painel de aprovações |
| Terminal SSH | `AdminToolsSshTerminal` | Terminal SSH web |
| Templates | `AdminToolsTemplates` | Editor, Importador, Lixeira, Tagger |
| Trigger Review | `AdminToolsTriggerReview` | Análise e revisão de triggers |
| User Control | `AdminToolsUserControl` | Controle de usuários inativos |

---

## 🔧 Instalação

### Pré-requisitos
- Zabbix 8.0+
- PHP 8.0+ com extensões YAML (opcional para importadores)
- MySQL/PostgreSQL
- Acesso administrativo ao Zabbix

### Passos

1. **Copiar Arquivos**
   ```bash
   cp -r AdminTools/ /usr/share/zabbix/ui/modules/ZABBIX.Widget/AdminTools/
   ```

2. **Configurar Permissões**
   ```bash
   sudo chmod 755 /usr/share/zabbix/ui/modules/ZABBIX.Widget/AdminTools/
   sudo chmod 644 /usr/share/zabbix/ui/modules/ZABBIX.Widget/AdminTools/views/*.php
   sudo chmod 644 /usr/share/zabbix/ui/modules/ZABBIX.Widget/AdminTools/actions/*.php
   sudo chmod 644 /usr/share/zabbix/ui/modules/ZABBIX.Widget/AdminTools/assets/*
   ```

3. **Habilitar Módulo**
   - `Administração > Geral > Módulos` → Escaneiar
   - Habilitar "AdminTools"
   - Configurar permissões para roles necessários

4. **Configurar Submódulos**
   - Habilitar cada submódulo individualmente
   - Configurar aprovações e permissões em `Ferramentas Administrativas > Configurações`

5. **Reiniciar**
   ```bash
   sudo systemctl restart zabbix-server
   ```

---

## ⚙️ Configurações Principais

### Aprovações
- **Usuários Approvers**: lista de usuários com poder de aprovação
- **Grupos Approvers**: grupos com poder de aprovação
- **Número de Aprovações**: quantas aprovações são necessárias
- **Habilitar por Submódulo**: cada submódulo pode ter aprovação on/off

### Permissões
- **Níveis**: `read` (visualizar), `write` (editar), `full` (deletar/aprovar)
- **Por Submódulo**: controle granular por funcionalidade
- **Menu Admin**: controle de acesso ao menu lateral
- **Viewer/Editor**: separação de visualizadores e editores

### Badges
- **Contadores**: habilitar/desabilitar por seção
- **Limpeza**: automática após acknowledge
- **Cache**: otimizado para performance

---

## 🔒 Segurança

| Aspecto | Implementação |
|--------|---|
| Permissões | Baseado em roles Zabbix 8.0 |
| Aprovações | Workflow com múltiplos approvers |
| Sessão | CSRF protection |
| SSH Terminal | Sessões limitadas (3 por usuário) |
| Lixeira | Retenção configurável |

---

## 🎯 Casos de Uso

### 1. Gestão de Mudanças Controlada
```
Editor → Alteração → Aprovação → Homologação → Produção
Cada etapa com controle de permissão e notificação
```

### 2. Auditoria Completa
```
Todas as alterações → Audit Log → Relatórios
Reconstrução de eventos de ACK/Resolved não nativos
```

### 3. Controle de Usuários
```
Monitorar inatividade → Alertas → Desabilitação automática
```

---

## ✅ Compatibilidade

- **Zabbix**: 8.0+ ✅
- **PHP**: 8.0+ ✅
- **MySQL/PostgreSQL**: Ambos ✅
- **Navegadores**: Chrome, Firefox, Safari, Edge (moderno) ✅

---

## 📈 Status

| Item | Status |
|------|--------|
| Dashboard | ✅ Centralizado |
| Configurações | ✅ Unificadas |
| Badges | ✅ Em tempo real |
| Services | ✅ 8 services |
| Submódulos | ✅ 12 módulos |
| **Pronto para Produção** | ✅ SIM |

---

**Versão**: 2.0.0 | **Status**: ✅ Pronto para Produção | **Zabbix**: 8.0+ | **Autor**: Alessandro Da Costa Santos

---

## 🛡️ Segurança & Persistência

Persiste configurações, permissões, filas de solicitações, lixeiras, notificações, visualizações e auditoria centralizada exclusivamente no banco PostgreSQL dedicado **`modules_<ZABBIX_DB>`** (`admin_tools_config` / tabelas por módulo e `admin_tools_audit`) via `actions/ModulesDb.php`, eliminando escrita em disco no DocumentRoot.

- **Protocolo de Segurança deste módulo:** [`SECURITY_PROTOCOL.md`](SECURITY_PROTOCOL.md)
- **Protocolo Global e Schema do Banco Dedicado:** [`docs/SECURITY_PROTOCOL_GLOBAL.md`](docs/SECURITY_PROTOCOL_GLOBAL.md) | [`database/schema_modules_db.sql`](database/schema_modules_db.sql)
