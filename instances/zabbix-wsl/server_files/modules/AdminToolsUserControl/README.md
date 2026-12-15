# 🎛️ Ferramentas Administrativas - Controle de Usuários | Módulo Zabbix 8.0

> Submódulo de controle e monitoramento de usuários inativos e desabilitados

![Status](https://img.shields.io/badge/Status-Pronto%20para%20Produ%C3%A7%C3%A3o-brightgreen)
![Versão](https://img.shields.io/badge/Vers%C3%A3o-2.0.0-blue)
![Zabbix](https://img.shields.io/badge/Zabbix-8.0+-blue)

---

## 📌 Sobre este Módulo

> ⚠️ **Pré-requisito Obrigatório — Módulo Núcleo `Ferramentas Administrativas`:**
> Habilitar apenas este submódulo em **Administration → General → Modules** **não é suficiente** para que ele apareça no menu ou funcione. É obrigatório habilitar também o módulo núcleo **Ferramentas Administrativas** (`AdminTools`) e conceder as permissões ao usuário em **Ferramentas Administrativas → Configurações**.

Submódulo de **Ferramentas Administrativas** que fornece controle e monitoramento de usuários do Zabbix, com foco em inatividade e desabilitação. Requer o módulo núcleo **Ferramentas Administrativas** (`AdminTools`) habilitado.

### Funcionalidades
- 👥 **Controle de Usuários**: listagem e filtragem de usuários
- 📊 **Resumo Estatístico**: totais por status
- 🔄 **Sync**: sincronização automática de dados
- ✏️ **Atualização em Massa**: atualização de status de usuários

---

## ✨ Principais Características

### 👥 Tela de Controle (`admintools.user.control`)
- Listagem completa de usuários do Zabbix com:
  - Username, nome, sobrenome
  - Data de criação
  - Último login
  - Dias sem login
  - Status (active, inactive, no_record, disabled)
- **Sync Automático**: `UserControlService::sync(true)` na carga
- **Resumo Estatístico**:
  - Total de usuários
  - Inativos
  - Sem registro de login
  - Desabilitados
- **Filtros**:
  - Username (busca em username, name, surname)
  - Status: all, active, inactive, no_record, disabled
- **Ordenação**:
  - username, created_at, last_login, days (sem login)
  - Ordem ascendente ou descendente
- **Filtragem Lógica**:
  - `active`: não desabilitado e não inativo
  - `inactive`: inativo
  - `no_record`: sem registro de login
  - `disabled`: desabilitado
- **Ordenação por Dias**: sem registro = `PHP_INT_MAX` (sempre no final)

### ✏️ Atualização (`admintools.user.control.update`)
- Atualização de status de usuários
- Serviço dedicado `UserControlService`

---

## 📁 Estrutura de Arquivos

```
AdminToolsUserControl/
├── manifest.json                  ← Submódulo de Ferramentas Administrativas
├── Module.php                     ← Verificação de dependência e permissões
├── README.md                      ← Este arquivo
│
├── views/
│   └── admintools.user.control.php    ← Tela de controle de usuários
│
└── actions/
    ├── UserControlAction.php      ← Tela principal
    ├── UserControlService.php     ← Serviço de controle
    └── UserControlUpdateAction.php← Atualização de usuários
```

---

## 🔧 Instalação

### Pré-requisitos
- Módulo núcleo **Ferramentas Administrativas** (`AdminTools`) habilitado
- Permissão `user_control` (read/write) configurada

### Passos

1. **Habilitar Submódulo**
   - `Administração > Geral > Módulos`
   - Habilitar "Ferramentas Administrativas - Controle de Usuários"

2. **Configurar Permissões**
   - `Ferramentas Administrativas > Configurações`
   - Configurar permissão de user_control

3. **Verificar**
   - Menu: `Ferramentas Administrativas > Controle de Usuários`
   - Verificar resumo estatístico e listagem

---

## 🔒 Segurança

| Aspecto | Implementação |
|--------|---|
| Permissões | Baseado em roles do AdminTools |
| Níveis | read / write |
| Sync | Automático na carga |
| Dados | Apenas leitura do Zabbix API |

---

## ✅ Compatibilidade

- **Zabbix**: 8.0+ ✅
- **PHP**: 8.0+ ✅
- **Dependência**: AdminTools ✅

---

**Versão**: 2.0.0 | **Status**: ✅ Pronto para Produção | **Zabbix**: 8.0+ | **Autor**: Alessandro Da Costa Santos

---

## 🛡️ Segurança & Persistência

Persiste o registro durável de logins/cadastro em `admin_tools_user_control_registry` e audita ações sobre usuários em **`admin_tools_audit`** no banco dedicado **`modules_<ZABBIX_DB>`**.

- **Protocolo de Segurança deste módulo:** [`SECURITY_PROTOCOL.md`](SECURITY_PROTOCOL.md)
- **Protocolo Global e Schema do Banco Dedicado:** [`../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md`](../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md) | [`../AdminTools/database/schema_modules_db.sql`](../AdminTools/database/schema_modules_db.sql)
