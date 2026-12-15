# 🎛️ Ferramentas Administrativas - Descoberta de Hosts | Módulo Zabbix 8.0

> Submódulo de descoberta automática de hosts na rede

![Status](https://img.shields.io/badge/Status-Pronto%20para%20Produ%C3%A7%C3%A3o-brightgreen)
![Versão](https://img.shields.io/badge/Vers%C3%A3o-2.0.0-blue)
![Zabbix](https://img.shields.io/badge/Zabbix-8.0+-blue)

---

## 📌 Sobre este Módulo

> ⚠️ **Pré-requisito Obrigatório — Módulo Núcleo `Ferramentas Administrativas`:**
> Habilitar apenas este submódulo em **Administration → General → Modules** **não é suficiente** para que ele apareça no menu ou funcione. É obrigatório habilitar também o módulo núcleo **Ferramentas Administrativas** (`AdminTools`) e conceder as permissões ao usuário em **Ferramentas Administrativas → Configurações**.

Submódulo de **Ferramentas Administrativas** que automatiza a descoberta de hosts na rede, com gestão de quarentena e homologação. Requer o módulo núcleo **Ferramentas Administrativas** (`AdminTools`) habilitado.

### Funcionalidades
- 🔍 **Descoberta de Hosts**: varredura automática de hosts na rede
- 🏷️ **Tags Automáticas**: classificação por ambiente (HOMOLOGACAO/PRODUCAO)
- ✅ **Reconhecimento**: ack de hosts descobertos
- 🔄 **Processamento**: atualização automática de tags AMB.ZBX

---

## ✨ Principais Características

### 🔍 Tela de Descoberta (`admintools.discovery`)
- Listagem de hosts descobertos com filtros avançados:
  - Hostname, DNS, IP, Porta
  - Status (monitorado/não monitorado)
  - Grupo de monitoramento
  - Template vinculado
  - Proxy Zabbix
  - Tags
- Avaliação lógica (AND/OR) para filtros de tags
- Paginação otimizada
- Ações em massa: reconhecimento de hosts

### 🔄 Execução de Descoberta (`admintools.discovery.run`)
- Processamento em lote dos hosts descobertos
- Classificação automática por ambiente:
  - **HOMOLOGACAO**: hosts com tag `AMB.ZBX` e quarantine_days > 0
  - **PRODUCAO**: hosts sem tag AMB.ZBX ou quarantine_days = 0
- Adição automática da tag `AMB.ZBX` em hosts sem classificação
- Notificações automáticas

---

## 📁 Estrutura de Arquivos

```
AdminToolsDiscovery/
├── manifest.json                  ← Submódulo de Ferramentas Administrativas
├── Module.php                     ← Verificação de dependência e permissões
├── README.md                      ← Este arquivo
│
├── views/
│   └── admintools.discovery.php   ← Tela de descoberta
│
└── actions/
    ├── DiscoveryAction.php        ← Listagem e filtros
    └── RunDiscoveryAction.php     ← Execução da descoberta
```

---

## 🔧 Instalação

### Pré-requisitos
- Módulo núcleo **Ferramentas Administrativas** (`AdminTools`) habilitado
- Permissão `discovery` (read/write) configurada
- Configuração de quarantine_days em `data/config.json`

### Passos

1. **Habilitar Submódulo**
   - `Administração > Geral > Módulos`
   - Habilitar "Ferramentas Administrativas - Descoberta de Hosts"

2. **Configurar**
   - `Ferramentas Administrativas > Configurações`
   - Configurar `quarantine_days` (padrão: 7 dias)
   - Configurar permissões de discovery

3. **Verificar**
   - Menu: `Ferramentas Administrativas > Descoberta de Hosts`
   - Executar descoberta e verificar classificação

---

## 🔒 Segurança

| Aspecto | Implementação |
|--------|---|
| Permissões | Baseado em roles do AdminTools |
| Níveis | read / write |
| Quarentena | Configurável por ambiente |

---

## ✅ Compatibilidade

- **Zabbix**: 8.0+ ✅
- **PHP**: 8.0+ ✅
- **Dependência**: AdminTools ✅

---

**Versão**: 2.0.0 | **Status**: ✅ Pronto para Produção | **Zabbix**: 8.0+ | **Autor**: Alessandro Da Costa Santos

---

## 🛡️ Segurança & Persistência

Grava toda a auditoria de execuções diretamente na tabela **`admin_tools_audit`** do banco dedicado **`modules_<ZABBIX_DB>`**, sem escrita em arquivos locais de log/status no disco.

- **Protocolo de Segurança deste módulo:** [`SECURITY_PROTOCOL.md`](SECURITY_PROTOCOL.md)
- **Protocolo Global e Schema do Banco Dedicado:** [`../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md`](../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md) | [`../AdminTools/database/schema_modules_db.sql`](../AdminTools/database/schema_modules_db.sql)
