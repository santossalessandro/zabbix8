# Cenários de Operação GitOps & Rollback — Zabbix WSL (`zabbix-wsl`)

Guia operacional da instância **Zabbix WSL** (`zabbix-wsl`) espelhando a arquitetura oficial do repositório `zabbix8` e documentando o fluxo do módulo nativo **GITOps & Versionamento (Zabbix 8.0)**.

```mermaid
flowchart LR
    UI["Edição no Zabbix 8.0 UI<br/>(Hosts, Templates, Macros, Config)"] --> AUDIT["Audit Log Nativo<br/>(auditlog.get DE -> PARA)"]
    MOD["Módulo GITOps & Versionamento<br/>Auto-Sync / Manual"] --> EXP["ZabbixExporter + ReadmeBuilder<br/>(YAML + READMEs + catalog.json)"]
    AUDIT --> MOD
    EXP -->|SHA-1 sem mudança| NOOP["0 Commits Vazios"]
    EXP -->|Mudança real detectada| GIT["Commit Atômico DD.MM.AAAA-NNNNN<br/>Autor Nominal Zabbix + Co-authored-by"]
    GIT --> RB["Visualizador Split + Dry-Run<br/>+ Rollback Reversivo (RBAC)"]
```

## 1. Modelos de Sincronização Suportados

| Modelo | Como Opera | Governança & Auditoria |
| :--- | :--- | :--- |
| **Módulo Nativo Zabbix 8.0 (`GITOps & Versionamento`)** | Executa dentro do próprio Zabbix (`HTTPS/PAT` ou `Git sobre SSH`), versionando API + arquivos locais do servidor + auditoria P0–P3 + `README.md` de todas as pastas | Autor nominal extraído do Audit Log do Zabbix + RBAC em 2 camadas (`Role Zabbix E Grupo de Usuários`) |
| **Cenário 1 — Script + CRON Local (`zabbix8/scripts/auto_sync.sh`)** | Agendamento `crontab` local com `flock` exportando templates em cascata | Ideal para laboratórios/VMs dedicadas sem runner externo |
| **Cenário 2 — Pipeline Corporativo (GitHub Actions / Azure DevOps)** | Self-Hosted Runner interno com Pull Request, Dry-Run automático (`importcompare`) e aprovação 4-olhos | Recomendado para propagação multi-instância (HML → PRD) |

## 2. Atualização Automática de `README.md` e `catalog.json`

Por padrão arquitetural do módulo, **toda inclusão, exclusão ou alteração** nas características abaixo atualiza deterministicamente os arquivos `README.md` e `catalog.json` da instância:

- **Hosts (`hosts/README.md` + `hosts/catalog.json` + `README.md`):** quantidade de hosts (ativos/desativados), grupos, **tags de host**, **macros de host** (texto/secret/vault), **interfaces** (`Agent`, `SNMP`, `IPMI`, `JMX`), templates vinculados e contadores de itens, triggers, gráficos e LLD.
- **Templates (`templates/README.md` + `templates/catalog.json` + `README.md`):** quantidade de templates, pastas em cascata por grupo, **itens**, **gráficos (`graphs`)**, **regras de descoberta (`discovery / LLD`)**, **triggers**, **tags de template**, **macros de template**, dashboards e cenários web.
- **Módulos, Usuários, Configuração e Segurança (`modules/README.md`, `usuarios/README.md`, `config/README.md`, `infra/README.md`, `infra/SECURITY-AUDIT.md`):** inventários sanitizados e score P0–P3.

## 3. Política de Rollback e Elevação de Privilégio

> **Importante:** Operações de **Rollback Real** (desfazer criação apagando o objeto, desfazer exclusão recriando o objeto do commit pai ou reverter edição) exigem **elevação administrativa** (`Role Super Admin` no Zabbix combinada com o `Grupo de Usuários Zabbix` definido em *Configurações → Permissões*). Sempre execute o **Dry-Run (`configuration.importcompare`)** antes de aplicar em produção.
