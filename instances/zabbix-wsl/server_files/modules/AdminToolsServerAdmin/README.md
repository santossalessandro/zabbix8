# 🎛️ Ferramentas Administrativas - Administração do Servidor | Módulo Zabbix 8.0

> Submódulo de administração, monitoramento e configuração do Zabbix Server e HA Cluster

![Status](https://img.shields.io/badge/Status-Pronto%20para%20Produ%C3%A7%C3%A3o-brightgreen)
![Versão](https://img.shields.io/badge/Vers%C3%A3o-2.0.0-blue)
![Zabbix](https://img.shields.io/badge/Zabbix-8.0+-blue)

---

## 📌 Sobre este Módulo

> ⚠️ **Pré-requisito Obrigatório — Módulo Núcleo `Ferramentas Administrativas`:**
> Habilitar apenas este submódulo em **Administration → General → Modules** **não é suficiente** para que ele apareça no menu ou funcione. É obrigatório habilitar também o módulo núcleo **Ferramentas Administrativas** (`AdminTools`) e conceder as permissões ao usuário em **Ferramentas Administrativas → Configurações**.

Submódulo de **Ferramentas Administrativas** que fornece ferramentas de administração do Zabbix Server, incluindo monitoramento de saúde, configuração e gerenciamento de HA Cluster. Requer o módulo núcleo **Ferramentas Administrativas** (`AdminTools`) habilitado.

### Funcionalidades
- 🏥 **Health Monitoring**: métricas de desempenho do servidor
- ⚙️ **Configuração**: edição do zabbix_server.conf
- 🔄 **HA Cluster**: gerenciamento de alta disponibilidade
- 📊 **Dashboard**: visão consolidada do servidor

---

## ✨ Principais Características

### 🏥 Health Monitoring (`admintools.server.admin` - aba Health)
- Métricas de desempenho do Zabbix Server:
  - Processos (pollers, managers, workers)
  - Queue de processamento
  - Performance de queries
  - Uso de memória e CPU
  - Taxa de itens processados
- Indicadores de saúde em tempo real
- Alertas de degradação

### ⚙️ Configuração (`admintools.server.admin` - aba Config)
- Visualização e edição do `zabbix_server.conf`
- Parâmetros organizados por seções:
  - Geral (LogFile, PIDFile, DB host/port/user/password)
  - Performance (CacheSize, HistoryCacheSize, etc.)
  - Alerts (AlertScriptsPath, ExternalScripts)
  - Monitoring (Timeout, UnreachablePeriod, etc.)
- Edição controlada por permissão
- Caminho do arquivo detectado automaticamente:
  - Primário: `/opt/docker/zabbix/server/zabbix_server.conf`
  - Fallback: caminho padrão do sistema

### 🔄 HA Cluster (`admintools.server.admin` - aba HA)
- Informações do cluster HA:
  - Status dos nós
  - Leader atual
  - Heartbeat e sincronização
  - Configuração de HA
- Gerenciamento controlado por permissão
- Detecção automática do docker-compose.yml

---

## 📁 Estrutura de Arquivos

```
AdminToolsServerAdmin/
├── manifest.json                  ← Submódulo de Ferramentas Administrativas
├── Module.php                     ← Verificação de dependência e permissões
├── README.md                      ← Este arquivo
│
├── views/
│   └── admintools.server.admin.php    ← Dashboard do servidor
│
├── actions/
│   ├── ServerAdminAction.php      ← Dashboard principal
│   ├── ServerAdminSaveAction.php  ← Salvamento de configurações
│   ├── ServerAdminHaAction.php    ← Gerenciamento HA
│   └── ServerAdminService.php     ← Serviço de administração
│
└── assets/
    ├── css/server-admin.css       ← Estilos do dashboard
    └── js/server-admin.js         ← Lógica interativa
```

---

## 🔧 Instalação

### Pré-requisitos
- Módulo núcleo **Ferramentas Administrativas** (`AdminTools`) habilitado
- Permissão `server_admin` (read/write) configurada
- Acesso ao arquivo de configuração do Zabbix Server
- Acesso ao sistema de arquivos do servidor

### Passos

1. **Habilitar Submódulo**
   - `Administração > Geral > Módulos`
   - Habilitar "Ferramentas Administrativas - Administração do Servidor"

2. **Configurar Permissões**
   - `Ferramentas Administrativas > Configurações`
   - Configurar permissão de server_admin
   - Habilitar edição de config e HA separadamente

3. **Verificar**
   - Menu: `Ferramentas Administrativas > Administração do Servidor`
   - Verificar health, config e HA tabs

---

## 🔒 Segurança

| Aspecto | Implementação |
|--------|---|
| Permissões | Baseado em roles do AdminTools |
| Níveis | read / write |
| Config | Edição controlada por flag separada |
| HA | Gerenciamento controlado por flag separada |
| Arquivos | Detecção automática de caminho |

---

## ✅ Compatibilidade

- **Zabbix**: 8.0+ ✅
- **PHP**: 8.0+ ✅
- **Docker**: Suporte a container detection ✅
- **Dependência**: AdminTools ✅

---

**Versão**: 2.0.0 | **Status**: ✅ Pronto para Produção | **Zabbix**: 8.0+ | **Autor**: Alessandro Da Costa Santos

---

## 🛡️ Segurança & Persistência

Grava auditorias administrativas na tabela **`admin_tools_audit`** do banco dedicado **`modules_<ZABBIX_DB>`**; edição de `zabbix_server.conf` e HA vem desabilitada por padrão.

- **Protocolo de Segurança deste módulo:** [`SECURITY_PROTOCOL.md`](SECURITY_PROTOCOL.md)
- **Protocolo Global e Schema do Banco Dedicado:** [`../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md`](../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md) | [`../AdminTools/database/schema_modules_db.sql`](../AdminTools/database/schema_modules_db.sql)
