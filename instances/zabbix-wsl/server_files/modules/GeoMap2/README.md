# GeoMap2 Widget - Zabbix

Widget de mapa geográfico com suporte a **linhas de conexão entre hosts** baseadas em itens.

## Funcionalidades

- **Mapa Geográfico**: Exibe hosts no mapa com base nas coordenadas de inventário
- **Linhas de Conexão**: Permite criar linhas entre dois hosts
- **Status das Linhas**: A cor da linha reflete o status dos itens monitorados
- **Labels nas Linhas**: Nome/descrição visível no centro de cada linha
- **Popup de Informações**: Clique na linha ou label para ver detalhes

## Configuração de Links

No campo "Host Links Configuration", configure as conexões entre hosts usando o formato:

```
host1_name;item_key;host2_name;item_key;label
```

### Exemplos:

```
# Conexão entre dois servidores via interface de rede
Server-POA;net.if.in[eth0];Server-SP;net.if.out[eth0];Link Principal 10G

# Conexão de backup
Server-POA;net.if.in[eth1];Server-RJ;net.if.out[eth1];Link Backup 1G

# Conexão de aplicação
App-Server-1;app.status;App-Server-2;app.status;Cluster App
```

### Formato:
- **host1_name**: Nome do primeiro host (exatamente como no Zabbix)
- **item_key**: Key do item do primeiro host para monitorar
- **host2_name**: Nome do segundo host
- **item_key**: Key do item do segundo host para monitorar
- **label**: Nome/descrição da conexão (aparece no mapa)

### Observações:
- Linhas começando com `#` são comentários
- Cada linha representa uma conexão
- Os hosts devem ter coordenadas de inventário configuradas (location_lat, location_lon)

## Cores das Linhas

| Status | Cor | Descrição |
|--------|-----|-----------|
| OK | Verde (#009900) | Ambos os itens sem problemas |
| Problema | Vermelho (severidade) | Um ou ambos os itens com trigger ativa |
| Desconhecido | Cinza (#999999) | Item não encontrado ou sem dados |

## Requisitos

- Zabbix 7.0+
- Hosts com inventário ativo (Manual ou Automático)
- Coordenadas de localização preenchidas no inventário dos hosts

## Instalação

1. Copie a pasta `GeoMap2` para `/usr/share/zabbix/ui/modules/ZABBIX.Widget/`
2. Vá em Administration → General → Modules
3. Clique em "Scan directory"
4. Habilite o módulo "GeoMap 2 - Links"

## Uso

1. Edite um dashboard
2. Adicione o widget "GeoMap 2 - Links"
3. Configure os grupos/hosts a exibir
4. No campo "Host Links Configuration", adicione suas conexões
5. Marque "Show link labels" se quiser ver os nomes no mapa
6. Salve

## Autor

PROCERGS - Companhia de Processamento de Dados do RS
