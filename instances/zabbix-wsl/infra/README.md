# Documentação de Infraestrutura — Zabbix WSL (`zabbix-wsl`)

> Mapeamento automático de arquitetura, ambiente de servidor, banco de dados e postura de segurança gerado pelo módulo nativo **GITOps & Versionamento (Zabbix 8.0)**.

## 1. Visão Geral do Zabbix

- **Versão do Zabbix:** `8.0.0`
- **Hostname:** `067c4b4ddf09`
- **Execução em Container:** Sim (Docker/OCI)
- **Sistema Operacional:** `Alpine Linux v3.24`
- **Kernel:** `Linux 6.18.58.1-microsoft-standard-WSL2 x86_64`
- **CPU / Memória:** `8 vCPU(s)` | `7798 MB RAM`
- **Servidor Web / PHP:** `nginx/1.30.7` | `PHP 8.5.13`

## 2. Inventário de Objetos Zabbix

| Recurso | Quantidade |
| :--- | ---: |
| Hosts Monitorados | 2 |
| Templates | 390 |
| Itens Coletados (Global) | 10289 |
| Triggers (Global) | 3664 |
| Usuários | 2 |
| Media Types | 40 |
| Regras de Network Discovery | 1 |
| Mapas de Rede | 1 |
| Módulos Registrados | 55 |

### 2.1 Somatórios Detalhados de Características (Hosts & Templates)

| Escopo | Indicador | Total |
| :--- | :--- | ---: |
| **Hosts** | Tags de Host (`tags`) | 0 (0 chaves distintas) |
| **Hosts** | Macros de Host (`macros`) | 0 (Texto: 0 · Secret: 0 · Vault: 0) |
| **Hosts** | Interfaces (`Agent / SNMP / IPMI / JMX`) | 2 (2 / 0 / 0 / 0) |
| **Hosts** | Templates Vinculados em Hosts | 2 |

## 3. Topologia de Proxies & Cluster HA

- Nenhum Zabbix Proxy registrado via API nesta instância.
- Cluster HA: modo Standalone (1 nó).

## 4. Banco de Dados

- **Tipo:** `POSTGRESQL`
- **Host / Porta:** `zbx-db:5432`
- **Database Zabbix:** `zabbix8` | **Database Módulos:** `SQLite (gitops_versionamento.sqlite)`
- **TLS para o Banco:** Desabilitado
- **Versão Engine:** `SQLite 3.54.1`

## 5. Verificação de Segurança & Vulnerabilidades (Protocolo P0 → P3)

- **Score de Segurança:** **15/100** (Nível de Risco: **Crítico**)
- **Achados:** 🔴 1 Crítico(s) | 🟠 4 Alto(s) | 🟡 5 Médio(s) | 🔵 1 Baixo(s) | 🟢 5 Aprovado(s)
- **Relatório completo:** [`SECURITY-AUDIT.md`](./SECURITY-AUDIT.md) | [`security-audit.yaml`](./security-audit.yaml)

## 6. Arquivos Versionados nesta Instância

- `config/` — Configurações globais, autenticação, housekeeping, macros, proxies e scripts globais
- `usuarios/` — Usuários, grupos, roles e auditoria sanitizada de alterações de senhas/tokens
- `templates/` & `hosts/` & `maps/` — Exports YAML oficiais importáveis pelo Zabbix (Dry-Run & Rollback)
- `modules/`, `mediatypes/`, `services/`, `discovery/` — Módulos registrados, webhooks, SLAs e descoberta
- `server_files/` — Arquivos locais do servidor (`/etc/zabbix`, `/etc/nginx`, `/etc/php*`, `alertscripts`, `externalscripts`, inventário SHA-256 dos módulos e overrides locais — 100% sanitizados)
- `infra/` — Documentação de infraestrutura, runtime, telemetria, banco de dados e auditoria P0–P3
