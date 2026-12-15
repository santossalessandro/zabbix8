# 🎛️ Ferramentas Administrativas - Templates | Módulo Zabbix 8.0

> Submódulo de gerenciamento completo de templates: editor, importador, lixeira e tagger

![Status](https://img.shields.io/badge/Status-Pronto%20para%20Produ%C3%A7%C3%A3o-brightgreen)
![Versão](https://img.shields.io/badge/Vers%C3%A3o-2.0.0-blue)
![Zabbix](https://img.shields.io/badge/Zabbix-8.0+-blue)

---

## 📌 Sobre este Módulo

> ⚠️ **Pré-requisito Obrigatório — Módulo Núcleo `Ferramentas Administrativas`:**
> Habilitar apenas este submódulo em **Administration → General → Modules** **não é suficiente** para que ele apareça no menu ou funcione. É obrigatório habilitar também o módulo núcleo **Ferramentas Administrativas** (`AdminTools`) e conceder as permissões ao usuário em **Ferramentas Administrativas → Configurações**.

Submódulo de **Ferramentas Administrativas** que fornece ferramentas completas para gerenciamento de templates: edição detalhada, importação com análise de similaridade, lixeira com restauração e tagger em massa. Requer o módulo núcleo **Ferramentas Administrativas** (`AdminTools`) habilitado.

### Funcionalidades
- ✏️ **Template Editor**: edição completa de templates
- 📥 **Template Importer**: importação com análise de similaridade e merge
- 🗑️ **Template Trash**: lixeira com restauração e exclusão permanente
- 🏷️ **Template Tagger**: tagger em massa de templates
- 🔄 **Mass Update**: atualização em massa de templates

---

## ✨ Principais Características

### ✏️ Template Editor (`admintools.template.editor`)
Editor completo de templates com abas especializadas:

| Aba | Funcionalidade |
|-----|---------------|
| **Geral** | Nome, vendor, description, status |
| **Items** | Criar/editar/excluir items (22 tipos suportados) |
| **Triggers** | Criar/editar/excluir triggers com 6 níveis de severidade |
| **Macros** | Gerenciamento de macros globais e locais |
| **Tags** | Adicionar/editar/remover tags |
| **Discovery** | Regras de discovery Low-Level Discovery |
| **Templates** | Vincular/desvincular templates pai |

- **Biblioteca de Templates**: listagem com filtros por nome e vendor
- Wildcard search: remove `*` e `?` e busca com `*term*`
- Todos os tipos de items e triggers suportados
- Severidades: Not classified, Info, Warning, Average, High, Disaster

### 📥 Template Importer (`admintools.template.importer`)
Importação inteligente com análise de similaridade:

- **Receber YAML**: exportações de templates de versões anteriores
- **Extrair DNA**: items, triggers, macros, tags, discovery
- **Comparar**: com templates existentes no Zabbix
- **Calcular Similaridade**:
  - **< 60%**: Template NOVO → `import_new`
  - **60-89%**: Template DIFERENTE → `merge` ou `import_tags`
  - **90-94%**: Template SIMILAR → `merge` com aviso
  - **95-99%**: Template QUASE IGUAL → `merge` com atenção especial
  - **100%**: Template IGUAL → ignorado automaticamente
- **Plano de Execução**: usuário escolhe ação para cada template
- **Parse de Expressões**: extrai função, item, operador e valor

### 🗑️ Template Trash (`admintools.template.trash`)
- Lixeira de templates com retenção configurável
- **Restauração**: individual ou em massa
- **Exclusão Permanente**: com confirmação
- Retenção configurável em configurações (1-3650 dias)

### 🏷️ Template Tagger (`admintools.template.tagger`)
- Tagger em massa de templates
- Aplicação de tags em lote
- Interface dedicada

### 🔄 Mass Update (`admintools.template.massupdate`)
- Atualização em massa de templates
- Aplicação de macros, tags, templates pai em lote

---

## 📁 Estrutura de Arquivos

```
AdminToolsTemplates/
├── manifest.json                  ← Submódulo de Ferramentas Administrativas
├── Module.php                     ← Verificação de dependência e permissões
├── README.md                      ← Este arquivo
│
├── views/
│   ├── admintools.template.editor.php   ← Editor de templates
│   ├── admintools.template.importer.php ← Importador com análise
│   ├── admintools.template.tagger.php   ← Tagger em massa
│   └── admintools.template.trash.php    ← Lixeira de templates
│
└── actions/
    ├── TemplateEditorAction.php       ← Editor completo
    ├── TemplateImporterAction.php     ← Importador com similaridade
    ├── TemplateTrashAction.php        ← Lixeira
    ├── TemplateTaggerAction.php       ← Tagger em massa
    ├── TemplateMassUpdateAction.php   ← Atualização em massa
    └── TagPatternService.php          ← Serviço de padrões de tags
```

---

## 🔧 Instalação

### Pré-requisitos
- Módulo núcleo **Ferramentas Administrativas** (`AdminTools`) habilitado
- Permissões `template_editor`, `template_importer`, `template_trash` configuradas
- Níveis: read / write / full
- Extensão YAML do PHP habilitada (para importador)

### Passos

1. **Habilitar Submódulo**
   - `Administração > Geral > Módulos`
   - Habilitar "Ferramentas Administrativas - Templates"

2. **Configurar Permissões**
   - `Ferramentas Administrativas > Configurações`
   - Configurar permissões por submódulo
   - Configurar limite de templates por batch (1-50)
   - Configurar retenção da lixeira

3. **Verificar**
   - Menu: `Ferramentas Administrativas > Templates > Editor`
   - Testar edição, importação e lixeira

---

## 🔒 Segurança

| Aspecto | Implementação |
|--------|---|
| Permissões | Baseado em roles do AdminTools |
| Níveis | read / write / full |
| Lixeira | Retenção configurável |
| Importação | Workflow de aprovação configurável |
| Similaridade | Análise automática de segurança |

---

## ✅ Compatibilidade

- **Zabbix**: 8.0+ ✅
- **PHP**: 8.0+ com YAML ✅
- **Dependência**: AdminTools ✅

---

**Versão**: 2.0.0 | **Status**: ✅ Pronto para Produção | **Zabbix**: 8.0+ | **Autor**: Alessandro Da Costa Santos

---

## 🛡️ Segurança & Persistência

Armazena padrões de tags em `admin_tools_templates_tag_patterns`, a Lixeira de Templates em `admin_tools_templates_trash` e todas as auditorias em **`admin_tools_audit`** no banco dedicado **`modules_<ZABBIX_DB>`**.

- **Protocolo de Segurança deste módulo:** [`SECURITY_PROTOCOL.md`](SECURITY_PROTOCOL.md)
- **Protocolo Global e Schema do Banco Dedicado:** [`../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md`](../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md) | [`../AdminTools/database/schema_modules_db.sql`](../AdminTools/database/schema_modules_db.sql)
