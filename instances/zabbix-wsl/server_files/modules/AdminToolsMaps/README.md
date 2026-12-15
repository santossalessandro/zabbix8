# 🎛️ Ferramentas Administrativas - Maps | Módulo Zabbix 8.0

> Submódulo de gerenciamento de mapas topológicos: editor e importador

![Status](https://img.shields.io/badge/Status-Pronto%20para%20Produ%C3%A7%C3%A3o-brightgreen)
![Versão](https://img.shields.io/badge/Vers%C3%A3o-2.0.0-blue)
![Zabbix](https://img.shields.io/badge/Zabbix-8.0+-blue)

---

## 📌 Sobre este Módulo

> ⚠️ **Pré-requisito Obrigatório — Módulo Núcleo `Ferramentas Administrativas`:**
> Habilitar apenas este submódulo em **Administration → General → Modules** **não é suficiente** para que ele apareça no menu ou funcione. É obrigatório habilitar também o módulo núcleo **Ferramentas Administrativas** (`AdminTools`) e conceder as permissões ao usuário em **Ferramentas Administrativas → Configurações**.

Submódulo de **Ferramentas Administrativas** que fornece ferramentas para edição e importação de mapas topológicos (sysmaps) do Zabbix. Requer o módulo núcleo **Ferramentas Administrativas** (`AdminTools`) habilitado.

### Funcionalidades
- 🗺️ **Map Editor**: edição completa de mapas topológicos
- 📥 **Map Importer**: importação de mapas via YAML/JSON/XML
- 📤 **Map Export**: exportação de mapas em múltiplos formatos
- 🗑️ **Map Deletion**: exclusão com motivo e aprovação

---

## ✨ Principais Características

### 🗺️ Map Editor (`admintools.map.editor`)
Editor completo de mapas topológicos com:

- **Listagem**: filtros por nome, paginação
- **Edição**: criação e modificação de mapas
  - Elementos do mapa (hosts, items, triggers, links)
  - Posicionamento de elementos
  - Ícones e estilos
  - Shapes e grupos
- **Exportação**: YAML, JSON ou XML
- **Exclusão**: com motivo obrigatório e fluxo de aprovação
- **Filtros**: nome do mapa, paginação

### 📥 Map Importer (`admintools.map.importer`)
- Importação de mapas via upload de arquivo
- Formatos suportados: **YAML**, **JSON**, **XML**
- Checagem de pré-requisitos:
  - Hosts existentes
  - Itens referenciados
  - Triggers referenciados
  - Grupos existentes
  - Imagens referenciadas
  - Submapas referenciados
- Fluxo de aprovação configurável
- Feedback detalhado de erros e warnings

---

## 📁 Estrutura de Arquivos

```
AdminToolsMaps/
├── manifest.json                  ← Submódulo de Ferramentas Administrativas
├── Module.php                     ← Verificação de dependência e permissões
├── README.md                      ← Este arquivo
│
├── views/
│   ├── admintools.map.editor.php      ← Editor de mapas
│   └── admintools.map.importer.php    ← Importador de mapas
│
└── actions/
    ├── MapEditorAction.php      ← Editor completo de mapas
    └── MapImporterAction.php    ← Importador YAML/JSON/XML
```

---

## 🔧 Instalação

### Pré-requisitos
- Módulo núcleo **Ferramentas Administrativas** (`AdminTools`) habilitado
- Permissões `map_editor`, `map_importer` configuradas
- Extensão YAML do PHP habilitada (para importador)
- Symfony YAML (opcional, via composer)

### Passos

1. **Habilitar Submódulo**
   - `Administração > Geral > Módulos`
   - Habilitar "Ferramentas Administrativas - Maps"

2. **Configurar Permissões**
   - `Ferramentas Administrativas > Configurações`
   - Configurar permissões de map_editor e map_importer
   - Habilitar aprovação para importação

3. **Verificar**
   - Menu: `Ferramentas Administrativas > Maps > Editor`
   - Testar criação e importação de mapas

---

## 🔒 Segurança

| Aspecto | Implementação |
|--------|---|
| Permissões | Baseado em roles do AdminTools |
| Níveis | read / write / full |
| Exclusão | Full permission + motivo obrigatório |
| Importação | Workflow de aprovação configurável |

---

## ✅ Compatibilidade

- **Zabbix**: 8.0+ ✅
- **PHP**: 8.0+ ✅
- **Dependência**: AdminTools ✅

---

**Versão**: 2.0.0 | **Status**: ✅ Pronto para Produção | **Zabbix**: 8.0+ | **Autor**: Alessandro Da Costa Santos

---

## 🛡️ Segurança & Persistência

Registra exclusões, importações e criação de dependências de mapas diretamente na tabela **`admin_tools_audit`** do banco dedicado **`modules_<ZABBIX_DB>`**.

- **Protocolo de Segurança deste módulo:** [`SECURITY_PROTOCOL.md`](SECURITY_PROTOCOL.md)
- **Protocolo Global e Schema do Banco Dedicado:** [`../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md`](../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md) | [`../AdminTools/database/schema_modules_db.sql`](../AdminTools/database/schema_modules_db.sql)
