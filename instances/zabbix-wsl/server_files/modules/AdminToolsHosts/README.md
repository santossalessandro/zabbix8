# 🎛️ Ferramentas Administrativas - Hosts | Módulo Zabbix 8.0

> Submódulo de gerenciamento completo de hosts: editor, importador e lixeira

![Status](https://img.shields.io/badge/Status-Pronto%20para%20Produ%C3%A7%C3%A3o-brightgreen)
![Versão](https://img.shields.io/badge/Vers%C3%A3o-2.0.0-blue)
![Zabbix](https://img.shields.io/badge/Zabbix-8.0+-blue)

---

## 📌 Sobre este Módulo

> ⚠️ **Pré-requisito Obrigatório — Módulo Núcleo `Ferramentas Administrativas`:**
> Habilitar apenas este submódulo em **Administration → General → Modules** **não é suficiente** para que ele apareça no menu ou funcione. É obrigatório habilitar também o módulo núcleo **Ferramentas Administrativas** (`AdminTools`) e conceder as permissões ao usuário em **Ferramentas Administrativas → Configurações**.

Submódulo de **Ferramentas Administrativas** que fornece ferramentas completas para gerenciamento de hosts: edição detalhada, importação em batch e lixeira com restauração. Requer o módulo núcleo **Ferramentas Administrativas** (`AdminTools`) habilitado.

### Funcionalidades
- ✏️ **Host Editor**: edição completa de hosts (Geral, Items, Triggers, Macros, Tags, Discovery, Web)
- 📥 **Host Importer**: importação em batch de hosts via YAML
- 🗑️ **Host Trash**: lixeira com restauração e exclusão permanente
- 🔄 **Mass Update**: atualização em massa de hosts

---

## ✨ Principais Características

### ✏️ Host Editor (`admintools.host.editor`)
Editor completo de hosts com abas especializadas:

| Aba | Funcionalidade |
|-----|---------------|
| **Geral** | Nome, grupo, status, proxy, tags, macros |
| **Items** | Criar/editar/excluir items (22 tipos suportados) |
| **Triggers** | Criar/editar/excluir triggers com 6 níveis de severidade |
| **Macros** | Gerenciamento de macros globais e locais |
| **Tags** | Adicionar/editar/remover tags |
| **Discovery** | Regras de discovery Low-Level Discovery |
| **Web** | Web scenarios e testes HTTP |
| **Templates** | Vincular/desvincular templates |

- Filtros avançados: nome, DNS, IP, porta, grupo, template, status, proxy, tags
- Suporte a todos os tipos de items: Zabbix Agent, Trapper, Simple Check, Internal, Agent Active, External, DB Monitor, IPMI, SSH, TELNET, Calculated, JMX, SNMP Trap, Dependent, HTTP Agent, SNMP Agent, Script, Browser
- Tipos de valor: Numeric (float/unsigned), Character, Log, Text, Binary
- Severidades: Not classified, Information, Warning, Average, High, Disaster

### 📥 Host Importer (`admintools.host.importer`)
- Importação em batch de hosts via arquivo YAML
- Processamento em lotes de 20 hosts por vez
- Verificação de hosts existentes (evita duplicação)
- Sessão persistente durante importação
- Feedback em tempo real do progresso

### 🗑️ Host Trash (`admintools.host.trash`)
- Lixeira de hosts com retenção configurável
- **Restauração**: individual ou em massa
- **Exclusão Permanente**: com confirmação e motivo
- **Envio para Lixeira**: com motivo opcional
- Filtros: nome, host deletado por, data
- Retenção configurável em configurações (1-3650 dias)

### 🔄 Mass Update (`admintools.host.massupdate`)
- Atualização em massa de hosts
- Aplicação de tags, macros, templates em lote

---

## 📁 Estrutura de Arquivos

```
AdminToolsHosts/
├── manifest.json                  ← Submódulo de Ferramentas Administrativas
├── Module.php                     ← Verificação de dependência e permissões
├── README.md                      ← Este arquivo
│
├── views/
│   ├── admintools.host.editor.php       ← Editor de hosts
│   ├── admintools.host.importer.php     ← Importador de hosts
│   └── admintools.host.trash.php        ← Lixeira de hosts
│
└── actions/
    ├── HostEditorAction.php       ← Editor completo de hosts
    ├── HostImporterAction.php     ← Importador YAML em batch
    ├── HostTrashAction.php        ← Lixeira com restore/delete
    └── HostMassUpdateAction.php   ← Atualização em massa
```

---

## 🔧 Instalação

### Pré-requisitos
- Módulo núcleo **Ferramentas Administrativas** (`AdminTools`) habilitado
- Permissões `host_editor`, `host_importer`, `host_trash` configuradas
- Níveis: read / write / full

### Passos

1. **Habilitar Submódulo**
   - `Administração > Geral > Módulos`
   - Habilitar "Ferramentas Administrativas - Hosts"

2. **Configurar Permissões**
   - `Ferramentas Administrativas > Configurações`
   - Configurar permissões por submódulo
   - Configurar retenção da lixeira

3. **Verificar**
   - Menu: `Ferramentas Administrativas > Hosts > Editor`
   - Testar edição, importação e lixeira

---

## 🔒 Segurança

| Aspecto | Implementação |
|--------|---|
| Permissões | Baseado em roles do AdminTools |
| Níveis | read / write / full |
| Lixeira | Retenção configurável |
| Exclusão | Full permission required |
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

Persiste a Lixeira de Hosts em `admin_tools_hosts_trash` e todas as edições individuais/em massa na tabela **`admin_tools_audit`** do banco dedicado **`modules_<ZABBIX_DB>`**.

- **Protocolo de Segurança deste módulo:** [`SECURITY_PROTOCOL.md`](SECURITY_PROTOCOL.md)
- **Protocolo Global e Schema do Banco Dedicado:** [`../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md`](../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md) | [`../AdminTools/database/schema_modules_db.sql`](../AdminTools/database/schema_modules_db.sql)
