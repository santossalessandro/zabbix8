# 🎛️ Ferramentas Administrativas - Revisão de Triggers | Módulo Zabbix 8.0

> Submódulo de análise e revisão de triggers com workflow de quarentena

![Status](https://img.shields.io/badge/Status-Pronto%20para%20Produ%C3%A7%C3%A3o-brightgreen)
![Versão](https://img.shields.io/badge/Vers%C3%A3o-2.0.0-blue)
![Zabbix](https://img.shields.io/badge/Zabbix-8.0+-blue)

---

## 📌 Sobre este Módulo

> ⚠️ **Pré-requisito Obrigatório — Módulo Núcleo `Ferramentas Administrativas`:**
> Habilitar apenas este submódulo em **Administration → General → Modules** **não é suficiente** para que ele apareça no menu ou funcione. É obrigatório habilitar também o módulo núcleo **Ferramentas Administrativas** (`AdminTools`) e conceder as permissões ao usuário em **Ferramentas Administrativas → Configurações**.

Submódulo de **Ferramentas Administrativas** que fornece ferramentas de análise e revisão de triggers, com workflow de quarentena e análise de problemas. Requer o módulo núcleo **Ferramentas Administrativas** (`AdminTools`) habilitado.

### Funcionalidades
- 🔍 **Trigger Analysis**: análise de triggers com tag de quarentena
- 📋 **Trigger Review**: revisão de triggers com Top 100 problemas
- ✏️ **Edit Popup**: edição rápida de triggers
- 🔄 **Bulk Actions**: ações em massa para análise e remoção

---

## ✨ Principais Características

### 🔍 Trigger Analysis (`admintools.trigger.analysis`)
- Análise de triggers individuais com workflow de quarentena
- Adição automática da tag `quarantine:yes` se não existir
- Fila de aprovação configurável:
  - Operação: `analysis`
  - Trigger ID, Host, Trigger name
  - Mensagem: "Aguardando avaliação antes da inclusão da tag quarantine:yes"
- Edição de trigger via popup dedicado

### 📋 Trigger Review (`admintools.trigger.review`)
- Revisão de triggers baseada no **Top 100 problemas** do Zabbix
- Mesma definição de problema do relatório Top 100 nativo:
  - `API::Event()->get()` com `countOutput` e `groupBy`
  - Últimas 24 horas (`time_from` = agora - 86400)
  - GroupBy por `objectid` (triggerid)
  - Ordenado por `rowscount` (quantidade de problemas)
- Filtros: host, nome, severidade, status
- Análise com arquivo `data/analysis.json`
- Summary de problemas por trigger
- Paginação otimizada

### ✏️ Edit Popup (`admintools.trigger.edit`)
- Popup de edição rápida de triggers
- Layout dedicado (layout.json)
- Salvamento via `admintools.trigger.save`

### 🔄 Bulk Actions
- **Bulk Analysis**: adicionar tag quarantine em massa
- **Bulk Remove Analysis**: remover tag quarantine em massa
- **Bulk Remove**: remover análise individual em massa

---

## 📁 Estrutura de Arquivos

```
AdminToolsTriggerReview/
├── manifest.json                  ← Submódulo de Ferramentas Administrativas
├── Module.php                     ← Verificação de dependência e permissões
├── README.md                      ← Este arquivo
│
├── views/
│   ├── admintools.trigger.analysis.php  ← Análise de triggers
│   ├── admintools.trigger.review.php    ← Revisão de triggers
│   ├── admintools.trigger.edit.php      ← Popup de edição
│   ├── triggers.analysis.php            ← Lista de análises
│   └── triggers.review.php              ← Lista de revisões
│
└── actions/
    ├── TriggerAnalysisAction.php        ← Análise individual
    ├── TriggerAnalysisBulkAction.php    ← Análise em massa
    ├── TriggerRemoveAnalysisAction.php  ← Remoção individual
    ├── TriggerRemoveAnalysisBulkAction.php ← Remoção em massa
    ├── TriggerReviewAction.php          ← Revisão Top 100
    ├── TriggerReviewList.php            ← Lista de revisões
    ├── TriggerEditAction.php            ← Edição de trigger
    ├── PopupTriggerEdit.php             ← Popup de edição
    └── SaveTriggerHost.php              ← Salvamento de trigger
```

---

## 🔧 Instalação

### Pré-requisitos
- Módulo núcleo **Ferramentas Administrativas** (`AdminTools`) habilitado
- Permissão `trigger_review` (read/write) configurada
- Threshold de sugestão configurado (padrão: 10)
- Aprovação habilitada para trigger_review

### Passos

1. **Habilitar Submódulo**
   - `Administração > Geral > Módulos`
   - Habilitar "Ferramentas Administrativas - Revisão de Triggers"

2. **Configurar**
   - `Ferramentas Administrativas > Configurações`
   - Configurar `trigger_review_suggestion_threshold`
   - Habilitar aprovação para trigger_review
   - Configurar badge de trigger_review

3. **Verificar**
   - Menu: `Ferramentas Administrativas > Trigger Review`
   - Verificar Top 100 problemas

---

## 🔒 Segurança

| Aspecto | Implementação |
|--------|---|
| Permissões | Baseado em roles do AdminTools |
| Níveis | read / write |
| Quarentena | Tag `quarantine:yes` automática |
| Aprovação | Workflow configurável |

---

## ✅ Compatibilidade

- **Zabbix**: 8.0+ ✅
- **PHP**: 8.0+ ✅
- **Dependência**: AdminTools ✅

---

**Versão**: 2.0.0 | **Status**: ✅ Pronto para Produção | **Zabbix**: 8.0+ | **Autor**: Alessandro Da Costa Santos

---

## 🛡️ Segurança & Persistência

Mantém o controle de quarentena/análise em `admin_tools_trigger_review_analysis` e audita alterações de triggers na tabela **`admin_tools_audit`** do banco dedicado **`modules_<ZABBIX_DB>`**.

- **Protocolo de Segurança deste módulo:** [`SECURITY_PROTOCOL.md`](SECURITY_PROTOCOL.md)
- **Protocolo Global e Schema do Banco Dedicado:** [`../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md`](../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md) | [`../AdminTools/database/schema_modules_db.sql`](../AdminTools/database/schema_modules_db.sql)
