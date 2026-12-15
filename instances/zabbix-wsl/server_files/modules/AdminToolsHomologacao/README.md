# 🎛️ Ferramentas Administrativas - Hosts em Homologação | Módulo Zabbix 8.0

> Submódulo de gestão de hosts em quarentena e homologação

![Status](https://img.shields.io/badge/Status-Pronto%20para%20Produ%C3%A7%C3%A3o-brightgreen)
![Versão](https://img.shields.io/badge/Vers%C3%A3o-2.0.0-blue)
![Zabbix](https://img.shields.io/badge/Zabbix-8.0+-blue)

---

## 📌 Sobre este Módulo

> ⚠️ **Pré-requisito Obrigatório — Módulo Núcleo `Ferramentas Administrativas`:**
> Habilitar apenas este submódulo em **Administration → General → Modules** **não é suficiente** para que ele apareça no menu ou funcione. É obrigatório habilitar também o módulo núcleo **Ferramentas Administrativas** (`AdminTools`) e conceder as permissões ao usuário em **Ferramentas Administrativas → Configurações**.

Submódulo de **Ferramentas Administrativas** que gerencia hosts em fase de homologação/quarentena antes de ir para produção. Requer o módulo núcleo **Ferramentas Administrativas** (`AdminTools`) habilitado.

### Funcionalidades
- 🏷️ **Hosts em Homologação**: listagem e gestão de hosts em quarentena
- ⬆️ **Promoção para Produção**: mover hosts de homologação para produção
- ✅ **Reconhecimento**: ack de hosts em homologação
- 🔄 **Classificação Automática**: por tag AMB.ZBX e quarantine_days

---

## ✨ Principais Características

### 🏷️ Tela de Homologação (`admintools.homologacao`)
- Listagem de hosts em fase de homologação com filtros avançados:
  - Hostname, DNS, IP, Porta
  - Status (monitorado/não monitorado)
  - Grupo de monitoramento
  - Template vinculado
  - Proxy Zabbix
  - Tags
- Avaliação lógica (AND/OR) para filtros de tags
- Paginação otimizada
- Ações em massa: reconhecimento de hosts

### ⬆️ Promoção de Hosts (`admintools.hosts.promote`)
- Movimentação de hosts de homologação para produção
- Atualização automática de tags AMB.ZBX
- Notificações automáticas
- Registro de auditoria da promoção

---

## 📁 Estrutura de Arquivos

```
AdminToolsHomologacao/
├── manifest.json                  ← Submódulo de Ferramentas Administrativas
├── Module.php                     ← Verificação de dependência e permissões
├── README.md                      ← Este arquivo
│
├── views/
│   └── admintools.homologacao.php ← Tela de homologação
│
└── actions/
    ├── HomologacaoAction.php      ← Listagem e filtros
    └── PromoteHostsAction.php     ← Promoção para produção
```

---

## 🔧 Instalação

### Pré-requisitos
- Módulo núcleo **Ferramentas Administrativas** (`AdminTools`) habilitado
- Permissão `homologacao` (read/write) configurada
- Configuração de quarantine_days em `data/config.json`

### Passos

1. **Habilitar Submódulo**
   - `Administração > Geral > Módulos`
   - Habilitar "Ferramentas Administrativas - Hosts em Homologação"

2. **Configurar**
   - `Ferramentas Administrativas > Configurações`
   - Configurar `quarantine_days` (padrão: 7 dias)
   - Configurar permissões de homologação

3. **Verificar**
   - Menu: `Ferramentas Administrativas > Hosts em Homologação`
   - Verificar hosts classificados corretamente

---

## 🔒 Segurança

| Aspecto | Implementação |
|--------|---|
| Permissões | Baseado em roles do AdminTools |
| Níveis | read / write |
| Promoção | Controlada por permissão |

---

## ✅ Compatibilidade

- **Zabbix**: 8.0+ ✅
- **PHP**: 8.0+ ✅
- **Dependência**: AdminTools ✅

---

**Versão**: 2.0.0 | **Status**: ✅ Pronto para Produção | **Zabbix**: 8.0+ | **Autor**: Alessandro Da Costa Santos

---

## 🛡️ Segurança & Persistência

Lê configurações (`quarantine_days`) de `admin_tools_config` e grava auditorias de promoção na tabela **`admin_tools_audit`** no banco dedicado **`modules_<ZABBIX_DB>`**, sem escrita em disco.

- **Protocolo de Segurança deste módulo:** [`SECURITY_PROTOCOL.md`](SECURITY_PROTOCOL.md)
- **Protocolo Global e Schema do Banco Dedicado:** [`../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md`](../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md) | [`../AdminTools/database/schema_modules_db.sql`](../AdminTools/database/schema_modules_db.sql)
