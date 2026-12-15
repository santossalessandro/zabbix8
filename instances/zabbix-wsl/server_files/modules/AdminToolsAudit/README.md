# 🎛️ Ferramentas Administrativas - Auditoria | Módulo Zabbix 8.0

> Submódulo de auditoria de Ferramentas Administrativas: logs detalhados, relatórios e gestão de registros

![Status](https://img.shields.io/badge/Status-Pronto%20para%20Produ%C3%A7%C3%A3o-brightgreen)
![Versão](https://img.shields.io/badge/Vers%C3%A3o-2.0.0-blue)
![Zabbix](https://img.shields.io/badge/Zabbix-8.0+-blue)

---

## 📌 Sobre este Módulo

> ⚠️ **Pré-requisito Obrigatório — Módulo Núcleo `Ferramentas Administrativas`:**
> Habilitar apenas este submódulo em **Administration → General → Modules** **não é suficiente** para que ele apareça no menu ou funcione. É obrigatório habilitar também o módulo núcleo **Ferramentas Administrativas** (`AdminTools`) e conceder as permissões ao usuário em **Ferramentas Administrativas → Configurações**.

Submódulo de **Ferramentas Administrativas** que fornece auditoria detalhada das ações realizadas no Zabbix. Requer o módulo núcleo **Ferramentas Administrativas** (`AdminTools`) habilitado.

### Funcionalidades
- 📋 **Lista de Auditoria**: registros detalhados de todas as ações
- 📊 **Relatórios Gerais**: visão consolidada com filtros avançados
- 📈 **Relatórios Exportáveis**: CSV para compliance
- 🧹 **Limpeza de Registros**: remover registros próprios da visualização

---

## ✨ Principais Características

### 📋 Lista de Auditoria (`admintools.audit.list`)
- Registros de todas as ações no Zabbix
- Filtros por: usuário, tipo de ação, objeto, nome do objeto, host
- Ações em massa: marcar como lido, excluir registros
- Reconhecimento de hosts descobertos (`BadgeService::acknowledgeDiscovery`)
- Paginação otimizada

### 📊 Relatórios Gerais (`admintools.audit.general`)
- Logs nativos do Zabbix (`API::AuditLog` com fallback para `DBselect`)
- Eventos de operação/reconhecimento (ACK, close, comment, suppress)
- Filtros por: usuário, ação, período (1, 7, 10, 15, 30 dias), objeto
- Opção de ocultar automações
- Reconstrução de logs para eventos não nativos

### 📈 Relatórios Exportáveis (`admintools.audit.reports`)
- Exportação CSV de relatórios de auditoria
- Filtros configuráveis
- Layout personalizado

---

## 📁 Estrutura de Arquivos

```
AdminToolsAudit/
├── manifest.json                  ← Submódulo de Ferramentas Administrativas
├── Module.php                     ← Verificação de dependência e permissões
├── README.md                      ← Este arquivo
│
├── views/
│   ├── admintools.audit.list.php          ← Lista de auditoria
│   ├── admintools.audit.general.php       ← Relatórios gerais
│   └── admintools.audit.reports.php       ← Relatórios exportáveis
│
└── actions/
    ├── AuditList.php                ← Lista de auditoria
    ├── AuditGeneralAction.php       ← Relatórios gerais
    ├── AuditReportsAction.php       ← Relatórios
    └── AuditReportsExportAction.php ← Exportação CSV
```

---

## 🔧 Instalação

### Pré-requisitos
- Módulo núcleo **Ferramentas Administrativas** (`AdminTools`) habilitado
- Permissão `audit` (read/write/full) configurada
- Usuário com acesso ao audit log do Zabbix

### Passos

1. **Habilitar Submódulo**
   - `Administração > Geral > Módulos`
   - Habilitar "Ferramentas Administrativas - Auditoria"

2. **Configurar Permissões**
   - `Ferramentas Administrativas > Configurações`
   - Habilitar auditoria e configurar approvers

3. **Verificar**
   - Menu: `Ferramentas Administrativas > Auditoria`
   - Verificar lista de registros

---

## 🔒 Segurança

| Aspecto | Implementação |
|--------|---|
| Permissões | Baseado em roles do AdminTools |
| Níveis | read / write / full |
| Limpeza | Usuário pode remover apenas seus próprios registros |

---

## ✅ Compatibilidade

- **Zabbix**: 8.0+ ✅
- **PHP**: 8.0+ ✅
- **Dependência**: AdminTools ✅

---

**Versão**: 2.0.0 | **Status**: ✅ Pronto para Produção | **Zabbix**: 8.0+ | **Autor**: Alessandro Da Costa Santos

---

## 🛡️ Segurança & Persistência

Lê e correlaciona toda a auditoria de automações diretamente da tabela **`admin_tools_audit`** no banco PostgreSQL dedicado **`modules_<ZABBIX_DB>`** (sem leitura/escrita em arquivos JSON no disco), com estado de visualização por usuário em `admin_tools_user_views`.

- **Protocolo de Segurança deste módulo:** [`SECURITY_PROTOCOL.md`](SECURITY_PROTOCOL.md)
- **Protocolo Global e Schema do Banco Dedicado:** [`../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md`](../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md) | [`../AdminTools/database/schema_modules_db.sql`](../AdminTools/database/schema_modules_db.sql)
