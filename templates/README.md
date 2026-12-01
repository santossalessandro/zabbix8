# Templates do Zabbix 8.0 (`zabbix8/templates`)

Catálogo versionado em cascata exportado diretamente da instância **Zabbix 8.0.0**.

- **Formato:** YAML nativo do Zabbix 8.0 (`configuration.export`), sem a linha volátil `date:` para manter `git diff` limpo.
- **Total de templates sincronizados:** **390**.
- **Índice programático:** [`catalog.json`](./catalog.json).

## Estrutura em Cascata por Grupo

| Pasta (`templates/...`) | Grupo no Zabbix | Quantidade |
| :--- | :--- | ---: |
| [`applications/`](./applications/) | `Templates/Applications` | 115 |
| [`cloud/`](./cloud/) | `Templates/Cloud` | 50 |
| [`databases/`](./databases/) | `Templates/Databases` | 33 |
| [`network-devices/`](./network-devices/) | `Templates/Network devices` | 128 |
| [`operating-systems/`](./operating-systems/) | `Templates/Operating systems` | 13 |
| [`power/`](./power/) | `Templates/Power` | 11 |
| [`san/`](./san/) | `Templates/SAN` | 9 |
| [`server-hardware/`](./server-hardware/) | `Templates/Server hardware` | 29 |
| [`telephony/`](./telephony/) | `Templates/Telephony` | 1 |
| [`video-surveillance/`](./video-surveillance/) | `Templates/Video surveillance` | 1 |
| [`custom/`](./custom/) | Templates customizados da equipe | 0 (reservado) |

## Como atualizar a partir do Zabbix Master

```bash
export ZABBIX_MASTER_URL="http://127.0.0.1:8080/api_jsonrpc.php"
export ZABBIX_MASTER_TOKEN="seu_token_api"
python3 scripts/export_from_master.py --clean --show-audit
git status
```

## Como validar (Dry-Run) e aplicar em outras instâncias

```bash
# Dry-run (configuration.importcompare) sem alterar o destino
python3 scripts/deploy_to_instances.py --instances instances.yaml --dry-run --files templates/operating-systems/linux-by-zabbix-agent.yaml

# Aplicar alteração (configuration.import com deleteMissing=false)
python3 scripts/deploy_to_instances.py --instances instances.yaml --apply --files templates/operating-systems/linux-by-zabbix-agent.yaml
```
