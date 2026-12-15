# 🎛️ Ferramentas Administrativas - Painel de Solicitações | Módulo Zabbix 8.0

> Submódulo de gestão de solicitações e aprovações de Ferramentas Administrativas

![Status](https://img.shields.io/badge/Status-Pronto%20para%20Produ%C3%A7%C3%A3o-brightgreen)
![Versão](https://img.shields.io/badge/Vers%C3%A3o-2.0.0-blue)
![Zabbix](https://img.shields.io/badge/Zabbix-8.0+-blue)

---

## 📌 Sobre este Módulo

> ⚠️ **Pré-requisito Obrigatório — Módulo Núcleo `Ferramentas Administrativas`:**
> Habilitar apenas este submódulo em **Administration → General → Modules** **não é suficiente** para que ele apareça no menu ou funcione. É obrigatório habilitar também o módulo núcleo **Ferramentas Administrativas** (`AdminTools`) e conceder as permissões ao usuário em **Ferramentas Administrativas → Configurações**.

Submódulo de **Ferramentas Administrativas** que gerencia o workflow de solicitações e aprovações. Requer o módulo núcleo **Ferramentas Administrativas** (`AdminTools`) habilitado.

### Funcionalidades
- 📋 **Painel de Solicitações**: fila de solicitações pendentes
- ✅ **Aprovações**: aprovar/rejeitar solicitações
- 🗑️ **Rejeição com Motivo**: popup de rejeição justificada
- 📜 **Histórico**: registro de todas as aprovações/rejeições
- 🔔 **Badges**: contadores de pendências no menu

---

## ✨ Principais Características

### 📋 Painel de Solicitações (`admintools.solicitations`)
- Fila de solicitações pendentes de aprovação
- Filtros e paginação otimizados
- Ações em massa:
  - **Marcar como Lido**: ack individual ou em massa
  - **Excluir do Histórico**: remoção da visualização
- Badges com contadores de pendências

### ✅ Aprovações (`admintools.approvals`)
- **Aprovar**: aceitação individual ou em massa
- **Rejeitar**: rejeição com motivo obrigatório via popup
- **Rollback**: desfazer aprovação anterior
- **Rejeição com Motivo**: popup dedicado (`admintools.solicitation.reject`)
- Controle de permissão: apenas approvers podem processar

### 🗑️ Rejeição com Motivo (`admintools.solicitation.reject`)
- Popup dedicado para rejeição de solicitações
- Campo obrigatório de motivo
- Registro automático no audit log
- Notificação ao solicitante

---

## 🔄 Workflow de Aprovação

```
┌─────────────────────┐
│ Usuário cria ação   │
│ (host, template,   │
│  trigger, map...)  │
└─────────┬───────────┘
          │
          ▼
┌─────────────────────┐
│ ApprovalService     │
│ queue()             │
│ Cria solicitação    │
└─────────┬───────────┘
          │
          ▼
┌─────────────────────┐
│ Badge atualizado    │
│ Notificação enviada │
└─────────┬───────────┘
          │
          ▼
┌─────────────────────┐
│ Approver revisa     │
│ no Painel de        │
│ Solicitações        │
└─────────┬───────────┘
          │
     ┌────┴────┐
     │         │
     ▼         ▼
┌────────┐ ┌────────┐
│ Aprovar│ │Rejeitar│
│        │ │+ Motivo│
└───┬────┘ └───┬────┘
    │          │
    ▼          ▼
┌────────┐ ┌────────┐
│ Ação   │ │ Ação   │
│ exec.  │ │ cancel.│
└────────┘ └────────┘
```

---

## 📁 Estrutura de Arquivos

```
AdminToolsRequests/
├── manifest.json                  ← Submódulo de Ferramentas Administrativas
├── Module.php                     ← Verificação de dependência e permissões
├── README.md                      ← Este arquivo
│
├── views/
│   ├── admintools.solicitations.php       ← Painel de solicitações
│   ├── admintools.approvals.php           ← Aprovações
│   └── admintools.solicitation.reject.php ← Popup de rejeição
│
└── actions/
    ├── SolicitationsAction.php          ← Painel (extende ApprovalsAction)
    ├── ApprovalsAction.php              ← Aprovações e rejeições
    └── ApprovalRejectPopupAction.php    ← Popup de rejeição
```

---

## 🔧 Instalação

### Pré-requisitos
- Módulo núcleo **Ferramentas Administrativas** (`AdminTools`) habilitado
- Permissão `solicitations` / `approver` configurada
- Usuários approvers definidos em configurações
- Número de aprovações necessárias configurado

### Passos

1. **Habilitar Submódulo**
   - `Administração > Geral > Módulos`
   - Habilitar "Ferramentas Administrativas - Painel de Solicitações"

2. **Configurar Approvers**
   - `Ferramentas Administrativas > Configurações`
   - Adicionar usuários/approvers
   - Configurar número de aprovações necessárias
   - Habilitar aprovação por submódulo

3. **Verificar**
   - Menu: `Ferramentas Administrativas > Solicitações`
   - Verificar badge com contador de pendências

---

## 🔒 Segurança

| Aspecto | Implementação |
|--------|---|
| Permissões | Baseado em roles do AdminTools |
| Níveis | read / approver |
| Rejeição | Motivo obrigatório |
| Isolamento | Usuário só vê suas solicitações |
| Rollback | Controlado por permissão |

---

## ✅ Compatibilidade

- **Zabbix**: 8.0+ ✅
- **PHP**: 8.0+ ✅
- **Dependência**: AdminTools ✅

---

**Versão**: 2.0.0 | **Status**: ✅ Pronto para Produção | **Zabbix**: 8.0+ | **Autor**: Alessandro Da Costa Santos

---

## 🛡️ Segurança & Persistência

Persiste a fila de solicitações, aprovações, rejeições e rollbacks em `admin_tools_solicitations` e audita execuções na tabela **`admin_tools_audit`** do banco dedicado **`modules_<ZABBIX_DB>`**.

- **Protocolo de Segurança deste módulo:** [`SECURITY_PROTOCOL.md`](SECURITY_PROTOCOL.md)
- **Protocolo Global e Schema do Banco Dedicado:** [`../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md`](../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md) | [`../AdminTools/database/schema_modules_db.sql`](../AdminTools/database/schema_modules_db.sql)
