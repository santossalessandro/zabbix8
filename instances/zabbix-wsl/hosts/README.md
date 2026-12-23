# Hosts Monitorados — Zabbix WSL (`zabbix-wsl/hosts`)

Inventário versionado em cascata por grupo de host exportado diretamente da instância **Zabbix WSL** (`zabbix-wsl`) pelo módulo nativo **GITOps & Versionamento**.

- **Formato:** YAML oficial do Zabbix 8.0 (`configuration.export`), pronto para **Dry-Run (`importcompare`)** e **Rollback Real** (incluindo recriação de host excluído e remoção de host criado indevidamente).
- **Atualização automática:** Qualquer adição, remoção ou edição de **tags de host, macros, interfaces, templates vinculados, status ou itens/triggers/graphs/LLD** atualiza automaticamente este `README.md` e o [`catalog.json`](./catalog.json).
- **Índices programáticos:** [`catalog.json`](./catalog.json) | [`index.yaml`](./index.yaml).

## 1. Somatórios Globais de Características dos Hosts

| Característica / Recurso | Total na Instância | Detalhamento |
| :--- | ---: | :--- |
| **Hosts Cadastrados** | **2** | Ativos: **2** · Desativados: **0** · Grupos: **1** |
| **Interfaces de Host (`interfaces`)** | **2** | Agent: `2` · SNMP: `0` · IPMI: `0` · JMX: `0` |
| **Tags de Host (`tags`)** | **0** | **0** chave(s) distinta(s) aplicada(s) nos hosts |
| **Macros de Host (`macros`)** | **0** | Texto: `0` · Secret: `0` · Vault: `0` *(valores secretos nunca expostos)* |
| **Templates Vinculados** | **2** | **2** template(s) distinto(s) anexado(s) aos hosts |
| **Itens nos Hosts (`items`)** | **126** | Soma de itens ativos/herdados nos hosts |
| **Triggers nos Hosts (`triggers`)** | **70** | Soma de triggers vinculadas aos hosts |
| **Gráficos nos Hosts (`graphs`)** | **8** | Soma de gráficos configurados nos hosts |
| **Regras de Descoberta (`discovery / LLD`)** | **6** | Regras LLD vinculadas aos hosts |
| **Cenários Web (`httpTests`)** | **0** | Monitoramentos Web nos hosts |

## 2. Estrutura em Cascata por Grupo de Host

| Pasta (`hosts/...`) | Grupo Primário | Hosts | Ativos | Interfaces | Tags | Macros | Templates | Itens | Triggers | Graphs | LLD |
| :--- | :--- | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| [`zabbix_servers/`](./zabbix_servers/) | `Zabbix servers` | **2** | 2 | 2 | 0 | 0 | 2 | 126 | 70 | 8 | 6 |

## 4. Inventário Detalhado de Características por Host

| Host Técnico | Nome Visível | Status | Grupo(s) | Interfaces | Templates Vinculados | Tags | Macros | Itens / Trig / Graphs / LLD | Arquivo YAML |
| :--- | :--- | :---: | :--- | :--- | :--- | :--- | :--- | :---: | :--- |
| `TESTE ALESSANDRO` | **TESTE ALESSANDRO** | 🟢 Ativo | Zabbix servers | **1**: `Agent 127.0.0.1:10050` | 0 | 0 | 0 | `0 / 0 / 0 / 0` | [`zabbix_servers/teste_alessandro.yaml`](./zabbix_servers/teste_alessandro.yaml) |
| `Zabbix server` | **Zabbix server** | 🟢 Ativo | Zabbix servers | **1**: `Agent 127.0.0.1:10050` | **2**: Linux by Zabbix agent, Zabbix server health | 0 | 0 | `126 / 70 / 8 / 6` | [`zabbix_servers/zabbix_server.yaml`](./zabbix_servers/zabbix_server.yaml) |
