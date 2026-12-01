# Módulo de Exemplo (`_example-module`)

Este subdiretório serve apenas como modelo de referência da estrutura em cascata exigida pelo Zabbix 8.0 (`manifest_version: 2.0`).

Para criar um novo módulo customizado:

1. Copie `_example-module/` para `modules/<NomeDoModulo>/`.
2. Ajuste `id`, `name`, `namespace` e `actions` no `manifest.json`.
3. Adicione `Module.php`, `actions/`, `views/` e `assets/` (CSS/JS públicos em `assets/`).
4. Se o módulo for **público/open-source**, libere o caminho no `.gitignore` raiz (`!modules/<NomeDoModulo>/`).
5. No Zabbix 8.0 UI, acesse **Administration → General → Modules → Scan directory**.
