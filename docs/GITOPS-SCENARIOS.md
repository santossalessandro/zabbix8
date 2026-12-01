# Cenários de Sincronização GitOps — Zabbix 8.0

Este documento apresenta os **dois modelos operacionais** suportados por este repositório para manter os templates do **Zabbix 8.0** versionados no Git e propagados com segurança para múltiplas instâncias.

> **Resumo executivo:** O Zabbix não envia commits nativamente ao Git quando um template é salvo na interface Web. A sincronização é sempre feita via **API JSON-RPC** (`configuration.export`, `configuration.importcompare`, `configuration.import` e `auditlog.get`), podendo ser orquestrada localmente via **CRON (Cenário 1)** ou de forma corporativa via **CI/CD + Self-Hosted Runner (Cenário 2)**.

---

## Comparativo Rápido

| Critério | Cenário 1 — Script + CRON (Local / Lab / VM) | Cenário 2 — Padrão Corporativo (CI/CD + Self-Hosted Runner) |
| :--- | :--- | :--- |
| **Onde roda a sincronização** | No próprio servidor/WSL Linux que tem acesso ao Zabbix | Em um **Self-Hosted Runner** dentro da rede interna da empresa |
| **Exposição do Zabbix à Internet** | Nenhuma (acesso local `127.0.0.1` ou LAN) | Nenhuma (runner inicia conexão HTTPS de saída para o Git) |
| **Detecção de alterações** | Automática a cada `N` minutos (padrão: 5 min via `crontab`) | Agendada (`cron` do pipeline) ou sob demanda (`workflow_dispatch`) |
| **Revisão / Aprovação (Governança)** | Opcional (pode enviar para `main` ou para branch `sync/zabbix-master`) | **Obrigatória** via Pull Request + Branch Protection + Code Owners |
| **Validação pré-deploy (Dry-Run)** | Manual ou integrada antes do `--apply` | **Automática em todo Pull Request** (`configuration.importcompare`) |
| **Propagação multi-instância** | `scripts/deploy_to_instances.py --instances instances.yaml` | Automática após merge em `main` (HML → PRD com aprovações) |
| **Auditoria de autor** | Audit Log do Zabbix gravado automaticamente na mensagem de commit | Audit Log do Zabbix + autor/revisor do Pull Request + histórico CI/CD |
| **Indicado para** | Laboratório, PoC, WSL, servidor único ou equipe enxuta | Produção corporativa, múltiplos Zabbix, compliance e gestão de mudanças (GMUD) |

---

## Cenário 1 — Sincronização Automática via Script + CRON

Ideal para ativar rapidamente em um servidor Linux ou WSL sem precisar instalar runners de CI/CD.

```mermaid
flowchart LR
    UI["Edição de Template<br/>no Zabbix 8.0 UI"] --> API["Zabbix 8.0 API<br/>127.0.0.1:8080"]
    CRON["CRON Linux<br/>a cada 5 min"] --> SYNC["scripts/auto_sync.sh<br/>(com flock)"]
    SYNC -->|export_from_master.py| API
    SYNC -->|Sem mudanças| NOOP["Encerra silenciosamente<br/>(0 commits vazios)"]
    SYNC -->|Mudança real + Audit Log| GIT["git commit + git push<br/>origin/main ou sync/*"]
```

### Como funciona o `scripts/auto_sync.sh`
1. **Proteção contra concorrência (`flock`):** evita duas execuções simultâneas caso uma exportação demore mais que o intervalo do cron.
2. **Exportação limpa:** chama [`scripts/export_from_master.py`](../scripts/export_from_master.py) removendo a linha volátil `date:` do YAML.
3. **Commit inteligente:** só cria commit se `git status --porcelain templates/` indicar mudança real.
4. **Rastreabilidade completa (Audit Log → Git Author):** consulta todos os tipos ligados a templates (`Template`, `Item`, `Trigger`, `Graph`, `Discovery`, `Protótipos`, `Web Scenario`, `Dashboard`, `Value Map`) + `user.get`, preenchendo:
   - **Author do commit Git:** `Nome Sobrenome (usuario) <usuario@zabbix.local>` com a **data/hora exata** da edição no Zabbix (`GIT_AUTHOR_DATE`). **O usuário do Zabbix não precisa ter conta cadastrada no Git/GitHub** — quem autentica o push é o *Committer* (conta de serviço).
   - **Título e corpo do commit:** usuário, nome completo, data/hora exata, IP de origem, ação (`CREATE`/`UPDATE`/`DELETE`), recurso e template alterado.
   - *(Dica corporativa: para identificar cada analista individualmente, cada membro deve usar sua conta nominal no Zabbix em vez da conta `Admin` compartilhada. Se quiser vincular avatares ao Git corporativo, basta configurar `ZABBIX_AUTHOR_DOMAIN=suaempresa.com.br` no `.env`.)*
5. **Rotação de log:** grava em `logs/auto_sync.log` (ignorado no `.gitignore`) com rotação automática acima de 5 MB.

### Passo a passo de ativação (Cenário 1)

```bash
cd /caminho/para/zabbix8

# 1. Garanta que existe um .env com ZABBIX_MASTER_TOKEN (ou ZABBIX_API_TOKEN)
cp .env.example .env && chmod 600 .env

# 2. Teste uma execução manual sem push antes de agendar
./scripts/auto_sync.sh --dry-run

# 3. Instale o agendamento automático no CRON (padrão: a cada 5 minutos na branch main)
./scripts/install_cron.sh --schedule "*/5 * * * *" --branch main

# Opcional: para exigir Pull Request mesmo no Cenário 1, envie para uma branch dedicada:
# ./scripts/install_cron.sh --schedule "*/5 * * * *" --branch sync/zabbix-master

# 4. Consulte status do agendamento e últimos logs
./scripts/install_cron.sh --status

# 5. Para remover o agendamento posteriormente:
./scripts/install_cron.sh --uninstall
```

### Propagando para outras instâncias no Cenário 1

```bash
cp instances.example.yaml instances.yaml
# Edite instances.yaml e exporte os tokens de cada instância no ambiente

# 1. Valide antes (Dry-Run — somente leitura)
python3 scripts/deploy_to_instances.py --instances instances.yaml --dry-run --changed-from-git HEAD~1

# 2. Aplique nas instâncias de destino (deleteMissing=false por padrão)
python3 scripts/deploy_to_instances.py --instances instances.yaml --apply --changed-from-git HEAD~1
```

---

## Cenário 2 — Padrão Corporativo (GitHub Actions / Azure DevOps + Self-Hosted Runner)

Arquitetura recomendada para ambientes empresariais com **segregação de funções**, **múltiplas instâncias Zabbix (HML, PRD-01, PRD-02, clientes)** e **trilha de auditoria completa**.

```mermaid
flowchart TB
    subgraph REDE["Rede Interna Corporativa (Sem Porta Exposta)"]
        MASTER["Zabbix Master / HML<br/>(UI onde a equipe edita)"]
        RUNNER["Self-Hosted Runner<br/>(Linux VM ou Container)"]
        PRD1["Zabbix PRD-01"]
        PRD2["Zabbix PRD-02"]
    end

    subgraph GIT["GitHub / Azure DevOps Corporativo"]
        PR["Pull Request Automático<br/>branch: sync/zabbix-master"]
        REVIEW["Revisão + Aprovação<br/>(Branch Protection + Code Owners)"]
        DRY["Pipeline Dry-Run<br/>configuration.importcompare"]
        MAIN["Branch main<br/>(Fonte da Verdade)"]
    end

    MASTER -->|1. API Export agendado/manual| RUNNER
    RUNNER -->|2. Abre PR com diff YAML| PR
    PR --> DRY
    DRY -->|3. Valida em HML/PRD sem alterar| RUNNER
    PR --> REVIEW
    REVIEW -->|4. Merge aprovado| MAIN
    MAIN -->|5. Dispara Deploy| RUNNER
    RUNNER -->|6. configuration.import| PRD1
    RUNNER -->|6. configuration.import| PRD2
```

### Fluxo de Governança (Passo a Passo)
1. **Edição controlada:** o analista altera o template no **Zabbix Master (Homologação/Referência)** — ou edita o `.yaml` diretamente no Git.
2. **Captura via Self-Hosted Runner:** o workflow [`.github/workflows/capture-master.yml`](../.github/workflows/capture-master.yml) roda dentro da rede corporativa, executa `export_from_master.py` e abre automaticamente um **Pull Request** com o diff exato em YAML.
3. **Validação automática no PR (`Dry-Run`):** o workflow [`.github/workflows/deploy-templates.yml`](../.github/workflows/deploy-templates.yml) executa `deploy_to_instances.py --dry-run` (`configuration.importcompare`) contra as instâncias alvo e exibe o impacto antes de qualquer alteração.
4. **Aprovação (Four-Eyes Principle):** um segundo engenheiro/coordenador revisa o `git diff` (ex.: novo threshold de trigger, item alterado, macro ajustada) e aprova o PR.
5. **Deploy automático pós-merge:** ao fazer merge na `main`, o pipeline aplica **apenas os templates modificados** (`--changed-from-git`) em todas as instâncias de produção habilitadas, mantendo `deleteMissing=false` por padrão para proteger histórico de métricas.
6. **Rollback instantâneo:** se uma alteração causar alertas falsos em produção, basta executar `git revert <commit>` na `main` que o pipeline restaura a versão anterior do template em todas as instâncias automaticamente.

### Guia de Implantação do Cenário 2

#### 1. Criar Token de API dedicado no Zabbix (Menor Privilégio)
Em cada instância Zabbix (Master, HML, PRD):
1. Crie uma Role/Usuário de serviço dedicada (ex.: `svc-gitops-templates`) com acesso **apenas** a **Configuration → Templates** e leitura de **Audit Log** (no Master).
2. Gere um **API Token** em *Users → API tokens* com política de rotação definida (ex.: 90 ou 180 dias).
3. Nunca utilize a conta `Admin` interativa nos pipelines.

#### 2. Instalar o Self-Hosted Runner na Rede Interna
No servidor Linux interno que alcança as APIs dos Zabbix:
1. No repositório GitHub, acesse **Settings → Actions → Runners → New self-hosted runner**.
2. Siga os comandos de download e registro fornecidos pelo GitHub e instale como serviço systemd:
   ```bash
   sudo ./svc.sh install
   sudo ./svc.sh start
   ```
3. O runner conecta-se ao GitHub apenas via **HTTPS de saída (porta 443)** — não é necessário abrir nenhuma porta de entrada no firewall para o Zabbix.

#### 3. Cadastrar Secrets no Repositório (ou Environments `hml` / `prd`)
Em **Settings → Secrets and variables → Actions**, cadastre:
- `ZABBIX_MASTER_URL` — Ex.: `https://zabbix-hml.empresa.local/api_jsonrpc.php`
- `ZABBIX_MASTER_TOKEN` — Token do usuário `svc-gitops-templates` no Master
- `ZABBIX_TARGET_URL` — URL da instância de destino (ou múltiplos secrets `ZABBIX_PRD01_TOKEN`, `ZABBIX_PRD02_TOKEN` usando `instances.yaml`)
- `ZABBIX_TARGET_TOKEN` — Token da instância de destino

#### 4. Apontar os Workflows para o Runner Interno
Nos arquivos [`.github/workflows/capture-master.yml`](../.github/workflows/capture-master.yml) e [`.github/workflows/deploy-templates.yml`](../.github/workflows/deploy-templates.yml), altere:
```yaml
runs-on: ubuntu-latest
```
para:
```yaml
runs-on: self-hosted
```

#### 5. Configurar Branch Protection na `main`
Em **Settings → Branches → Add branch protection rule** (`main`):
- Marque **Require a pull request before merging** (mínimo 1 revisor).
- Marque **Require status checks to pass before merging** (selecione o job `gitops-templates` de Dry-Run).
- Marque **Do not allow bypassing the above settings**.
- Opcionalmente, crie um arquivo `.github/CODEOWNERS` exigindo aprovação da equipe de Monitoramento/SRE em `templates/**`.

#### 6. Adaptação para Azure DevOps / GitLab CI
Como toda a lógica reside em scripts Python puros sem dependências externas ([`scripts/export_from_master.py`](../scripts/export_from_master.py) e [`scripts/deploy_to_instances.py`](../scripts/deploy_to_instances.py)), a migração para **Azure Pipelines** ou **GitLab CI** exige apenas invocar os mesmos dois comandos a partir de um **Self-Hosted Agent / GitLab Runner** interno, injetando os tokens via *Variable Groups* / *CI Variables*.

---

## Checklist de Segurança (Ambos os Cenários)

- [ ] Repositório corporativo configurado como **Privado** (caso contenha templates internos ou módulos proprietários).
- [ ] `.env` e `instances.yaml` nunca versionados (protegidos no `.gitignore`).
- [ ] Tokens de API com escopo restrito (sem credenciais `Admin` em claro).
- [ ] `deleteMissing=false` mantido como padrão no `deploy_to_instances.py` para evitar perda acidental de histórico.
- [ ] Validação `configuration.importcompare` (`--dry-run`) executada antes de qualquer aplicação em produção.
