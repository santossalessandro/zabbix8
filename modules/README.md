# Módulos do Zabbix 8.0 (`zabbix8/modules`)

Este diretório define a **estrutura em cascata** para módulos customizados do Frontend do Zabbix 8.0, montada no container `zbx-front` em modo **somente leitura (`:ro`)**:

```text
modules/
├── README.md                    # Esta documentação
├── modules-inventory.yaml       # Inventário sanitizado dos slots de módulos da instância local
├── _example-module/             # Molde padrão de módulo Zabbix 8.0 (manifest v2.0)
│   ├── manifest.json
│   └── README.md
└── <NomeDoModulo>/              # (Opcional / privado) Cada módulo em seu próprio subdiretório
    ├── manifest.json
    ├── Module.php
    ├── actions/
    ├── views/
    └── assets/
```

## Política de Segurança (Repositório Público vs. Módulos Privados)

1. **Zero código proprietário em repositório público:** O `.gitignore` da raiz bloqueia automaticamente subdiretórios adicionados em `modules/*` (mantendo versionados apenas `README.md`, `modules-inventory.yaml` e `_example-module/`).
2. **Montagem Read-Only (`:ro`):** No `docker-compose.yml`, o volume é montado como `:ro` em `/usr/share/zabbix/modules`, impedindo alteração de código PHP em tempo de execução.
3. **Hardening Nginx (`infra/nginx.conf`):** O Nginx bloqueia com **HTTP 403** qualquer acesso direto via browser a:
   - Pastas internas: `data/`, `bin/`, `tests/`, `scripts/`, `_backup/`, `mcp-server/`, `actions/`, `views/`
   - Extensões sensíveis: `.json`, `.sql`, `.conf`, `.bak*`, `.log`, `.sh`, `.py`, `.md`, `.yml`, `.yaml`, `.env`, `.php`, `.xml`, `.zip`, `.tar.gz`
   - Apenas assets legítimos em `/modules/<Modulo>/assets/*.css|js|svg|png|woff2` ficam acessíveis.
4. **Role dedicada no PostgreSQL:** Módulos que precisam persistir dados utilizam `ZBX_MODULES_DB_USER` / `ZBX_MODULES_DB_PASSWORD` (menor privilégio) e criptografia em repouso com `ZABBIX_MODULE_MASTER_KEY` (AES-256-GCM).

## Como conectar seus módulos privados

Você pode escolher uma das duas estratégias:

- **Opção A — Bind mount dedicado no host (padrão desta instância):**
  Defina `ZABBIX_MODULES_DIR=/opt/docker/zabbix/frontend/modules` no seu `.env` local apontando para o clone do seu repositório privado de módulos.
- **Opção B — Git Submodule privado (se este repositório for tornado privado):**
  ```bash
  git submodule add <URL_REPO_PRIVADO_MODULOS> modules/<NomeDoModulo>
  ```

## Ativando módulos no Zabbix 8.0

1. Acesse **Administration → General → Modules** no Frontend (`http://localhost:8080`).
2. Clique em **Scan directory** para detectar novos módulos montados em `/usr/share/zabbix/modules`.
3. Habilite apenas os módulos homologados (**Status: Enabled**).
