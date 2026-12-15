# 🎛️ Ferramentas Administrativas - Central de Notificações | Módulo Zabbix 8.0

> Submódulo de mensagens e notificações entre usuários de Ferramentas Administrativas

![Status](https://img.shields.io/badge/Status-Pronto%20para%20Produ%C3%A7%C3%A3o-brightgreen)
![Versão](https://img.shields.io/badge/Vers%C3%A3o-2.0.0-blue)
![Zabbix](https://img.shields.io/badge/Zabbix-8.0+-blue)

---

## 📌 Sobre este Módulo

> ⚠️ **Pré-requisito Obrigatório — Módulo Núcleo `Ferramentas Administrativas`:**
> Habilitar apenas este submódulo em **Administration → General → Modules** **não é suficiente** para que ele apareça no menu ou funcione. É obrigatório habilitar também o módulo núcleo **Ferramentas Administrativas** (`AdminTools`) e conceder as permissões ao usuário em **Ferramentas Administrativas → Configurações**.

Submódulo de **Ferramentas Administrativas** que fornece um sistema de mensagens e notificações entre usuários. Requer o módulo núcleo **Ferramentas Administrativas** (`AdminTools`) habilitado.

### Funcionalidades
- 💬 **Central de Notificações**: receber e gerenciar mensagens
- ✉️ **Nova Mensagem**: enviar mensagens para outros usuários
- ✅ **Marcar como Lido**: ack de notificações
- 🗑️ **Excluir**: remoção de notificações

---

## ✨ Principais Características

### 💬 Central de Notificações (`admintools.notifications`)
- Listagem de notificações do usuário atual
- Filtros e paginação otimizados
- Ações em massa:
  - **Marcar como Lido**: ack individual ou em massa
  - **Excluir**: remoção de notificações
- Badge com contador de não lidas no menu
- Notificações automáticas de:
  - Aprovações pendentes
  - Hosts em homologação
  - Triggers em análise
  - Mudanças de configuração

### ✉️ Nova Mensagem (`admintools.notification.message`)
- Envio de mensagens para outros usuários
- Interface de composição de mensagem
- Layout dedicado (layout.json)
- Destinatários: usuários individuais ou grupos

---

## 📁 Estrutura de Arquivos

```
AdminToolsNotifications/
├── manifest.json                  ← Submódulo de Ferramentas Administrativas
├── Module.php                     ← Verificação de dependência e permissões
├── README.md                      ← Este arquivo
│
├── views/
│   ├── admintools.notifications.php       ← Central de notificações
│   └── admintools.notification.message.php← Nova mensagem
│
└── actions/
    ├── NotificationsAction.php    ← Listagem e gestão de notificações
    └── NewMessageAction.php       ← Envio de novas mensagens
```

---

## 🔧 Instalação

### Pré-requisitos
- Módulo núcleo **Ferramentas Administrativas** (`AdminTools`) habilitado
- Permissão `notifications` (read/write) configurada
- Configuração `allow_user_messages` habilitada nas configurações

### Passos

1. **Habilitar Submódulo**
   - `Administração > Geral > Módulos`
   - Habilitar "Ferramentas Administrativas - Central de Notificações"

2. **Configurar**
   - `Ferramentas Administrativas > Configurações`
   - Habilitar `allow_user_messages` para mensagens entre usuários
   - Configurar badge de notificações

3. **Verificar**
   - Menu: `Ferramentas Administrativas > Notificações`
   - Verificar badge com contador no menu

---

## 🔒 Segurança

| Aspecto | Implementação |
|--------|---|
| Permissões | Baseado em roles do AdminTools |
| Níveis | read / write |
| Isolamento | Usuário só vê suas próprias notificações |
| Mensagens | Controladas por configuração global |

---

## ✅ Compatibilidade

- **Zabbix**: 8.0+ ✅
- **PHP**: 8.0+ ✅
- **Dependência**: AdminTools ✅

---

**Versão**: 2.0.0 | **Status**: ✅ Pronto para Produção | **Zabbix**: 8.0+ | **Autor**: Alessandro Da Costa Santos

---

## 🛡️ Segurança & Persistência

Armazena mensagens e recibos de leitura em `admin_tools_notifications` e auditorias de envio em **`admin_tools_audit`** no banco dedicado **`modules_<ZABBIX_DB>`**.

- **Protocolo de Segurança deste módulo:** [`SECURITY_PROTOCOL.md`](SECURITY_PROTOCOL.md)
- **Protocolo Global e Schema do Banco Dedicado:** [`../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md`](../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md) | [`../AdminTools/database/schema_modules_db.sql`](../AdminTools/database/schema_modules_db.sql)
