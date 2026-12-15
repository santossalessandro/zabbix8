# 🎛️ Item values (table) - Widget Zabbix 8.0

> Widget de tabela para exibição de valores de múltiplos itens selecionados, com colunas dinâmicas e suporte a certificados/URLs

![Status](https://img.shields.io/badge/Status-Pronto%20para%20Produ%C3%A7%C3%A3o-brightgreen)
![Versão](https://img.shields.io/badge/Vers%C3%A3o-1.4.0-blue)
![Zabbix](https://img.shields.io/badge/Zabbix-8.0+-blue)

---

## 📌 Sobre este Widget

Este é um **widget de dashboard** para Zabbix 8.0 que exibe os valores mais recentes de múltiplos itens selecionados em uma tabela, com colunas dinâmicas redimensionáveis e reordenáveis.

### Funcionalidades
- 📊 **Tabela Dinâmica**: valores de múltiplos itens em uma única view
- 🔄 **Host Dinâmico**: override do host via parâmetro `_hostid`
- 📐 **Colunas Redimensionáveis**: resize e reorder inline
- 🏷️ **Layouts**: uma linha por certificado/URL ou uma linha por item
- 🔒 **Certificados/URLs**: suporte nativo a expiração de certificados
- 📅 **Dias Restantes**: cálculo automático de dias até expiração

---

## ✨ Principais Características

### 📊 Tabela de Valores
- Exibição dos valores mais recentes coletados de itens selecionados
- Colunas dinâmicas com:
  - **Nome**: cabeçalho editável inline
  - **Data**: fonte de dados da coluna
  - **Match**: Key ou Name
  - **Item**: seletor de item (wildcard `*` suportado)
- Redimensionável e reordenável

### 🏷️ Tipos de Dados por Coluna

| Tipo | Descrição |
|------|-----------|
| **Certificate / URL** | Identificador de agrupamento (não é valor de item) |
| **Item value** | Último valor coletado do item correspondente |
| **Days remaining** | Dias restantes até expiração (requer item unixtime) |
| **Last check** | Timestamp da última coleta |

### 🔒 Suporte a Certificados

#### Nomeação de Colunas (v1.1)
- Layout: "One row per certificate / URL"
- Override host configurável
- Colunas com Add, Remove, Move up, Move down, inline editing
- Cada coluna tem Name (cabeçalho) e Data (fonte):
  - **Certificate / URL**: identificador de agrupamento
  - **Item value**: último valor coletado
  - **Days remaining**: dias calculados a partir de timestamp unix
  - **Last check**: timestamp da coleta

#### Match por Key ou Name
- `Match by: Key` → match case-sensitive
- `Match by: Name` → match case-insensitive
- `*` é o único wildcard suportado
- Colchetes `[]` são caracteres literais
- Exemplo:
  ```
  Name: Certificado     Data: Certificate / URL
  Name: Expiracao       Data: Item value    Match by: Key   Item: cert.not_after
  Name: Dias restantes  Data: Item value    Match by: Key   Item: ssl.cert.not_after.min
  ```

#### Chave de Certificado (v1.1)
- Parâmetro padrão: `1` (primeiro parâmetro da key)
- Identifica o certificado/URL para cada item
- Valores em colunas diferentes são unidos apenas quando identificadores são exatamente iguais
- Parâmetros quoted são tratados pelo parser nativo do Zabbix
- Alterar número do parâmetro se necessário
- Itens sem parâmetro nãoempty são mostrados separadamente

### 📅 Cálculo de Dias Restantes (v1.3)
- Selecionar "Days remaining until expiration" + chave de expiração
- Cálculo: `floor((expiration - current_server_time) / 86400)`
- **Não** relativo ao último tempo de coleta
- Todos os cells da resposta usam o mesmo current time
- Parcial arredondado para baixo:
  - < 24h restante = 0 dias
  - Expirado há 1 segundo = -1 dia
- Amostra de expiração mais recente deve estar dentro do período de history configurado
- Itens missing, disabled, unsupported, ambiguous, nonnumeric ou com units incorretas mostram mensagens explícitas
- Cell link para history do item original, não um novo item de dias

### 🎨 Visual Bands (Dashboard 475)
```
Base: FF465C (vermelho)
<= 3 dias: vermelho (FF465C) - incluindo expirados
4-10 dias: amarelo (FFD54F)
>= 11 dias: verde (0EC5A4)
```

---

## 📁 Estrutura de Arquivos

```
MultiItemValues/
├── manifest.json                  ← Definição do widget Zabbix 8.0
├── Widget.php                     ← Classe do widget
├── README.md                      ← Este arquivo
├── README.txt                     ← Documentação original
│
├── views/
│   ├── widget.edit.php            ← Configuração do widget
│   └── widget.view.php            ← Renderização da tabela
│
├── actions/
│   └── WidgetView.php             ← Controller do widget
│
├── assets/
│   ├── class.widget.js            ← Classe JavaScript do widget
│   └── widget.css                 ← Estilos do widget
│
├── includes/                      ← Serviços auxiliares
├── tests/                         ← Testes unitários
│
└── data/                          ← Dados de teste
```

---

## 🚀 Quick Start

1. **Manter MultiItemValues** no diretório de módulos frontend
2. **Administração > Geral > Módulos**: escanear diretório e habilitar "Item values (table)"
3. **Permissões**: permitir o widget no role do usuário se necessário
4. **Dashboard**: editar e adicionar widget "Item values (table)"
5. **Configurar**:
   - Layout: "One row per certificate / URL"
   - Override host: configurar se necessário
   - Adicionar colunas nomeadas e selecionar data source
   - Salvar widget e dashboard

---

## 🔧 Instalação

### Pré-requisitos
- Zabbix 8.0+
- PHP 8.0+
- Acesso ao painel de administração

### Passos

1. **Copiar Arquivos**
   ```bash
   cp -r MultiItemValues/ /usr/share/zabbix/ui/modules/ZABBIX.Widget/MultiItemValues/
   ```

2. **Configurar Permissões**
   ```bash
   sudo chmod 755 /usr/share/zabbix/ui/modules/ZABBIX.Widget/MultiItemValues/
   sudo chmod 644 /usr/share/zabbix/ui/modules/ZABBIX.Widget/MultiItemValues/views/*.php
   sudo chmod 644 /usr/share/zabbix/ui/modules/ZABBIX.Widget/MultiItemValues/assets/*
   ```

3. **Habilitar Widget**
   - `Administração > Geral > Módulos` → Escanear
   - Habilitar "Item values (table)"
   - Configurar permissões para roles necessários

4. **Verificar**
   - Editar dashboard
   - Adicionar widget "Item values (table)"
   - Configurar colunas e salvar

---

## 🔒 Segurança

| Aspecto | Implementação |
|--------|---|
| Permissões | Baseado em roles Zabbix 8.0 |
| Dados | Apenas leitura da API |
| Sessão | CSRF protection |
| Wildcard | `*` limitado a match parcial |

---

## 🎯 Casos de Uso

### 1. Monitoramento de Certificados
```
Dashboard → Widget "Item values (table)"
Layout: One row per certificate / URL
Colunas:
  - Certificado (Certificate / URL)
  - Expiracao (Item value, Key: cert.not_after)
  - Dias restantes (Days remaining, Key: cert.not_after)
Override host: servidor com certificados
```

### 2. Monitoramento de URLs
```
Dashboard → Widget "Item values (table)"
Layout: One row per certificate / URL
Colunas:
  - URL (Certificate / URL)
  - Status (Item value, Key: http.status)
  - Response time (Item value, Key: http.response.time)
```

### 3. Valores Múltiplos Genéricos
```
Dashboard → Widget "Item values (table)"
Layout: One row per item
Colunas:
  - CPU (Item value, Key: cpu.util)
  - Memory (Item value, Key: mem.used)
  - Disk (Item value, Key: disk.used)
```

---

## ✅ Compatibilidade

- **Zabbix**: 8.0+ ✅
- **PHP**: 8.0+ ✅
- **MySQL/PostgreSQL**: Ambos ✅
- **Navegadores**: Chrome, Firefox, Safari, Edge (moderno) ✅

---

## 📈 Status

| Item | Status |
|------|--------|
| Tabela Dinâmica | ✅ Colunas redimensionáveis |
| Certificate/URL | ✅ Suporte nativo |
| Dias Restantes | ✅ Cálculo automático |
| Wildcard Match | ✅ Key e Name |
| Layouts | ✅ Múltiplos layouts |
| **Pronto para Produção** | ✅ SIM |

---

**Versão**: 1.4.0 | **Status**: ✅ Pronto para Produção | **Zabbix**: 8.0+ | **Autor**: Alessandro Santos

---

## 🛡️ Segurança & Persistência

Widget 100% somente leitura sobre a API nativa do Zabbix 8.0, com **zero escrita em disco** e **zero banco de dados adicional**, compatível com DocumentRoot montado como `:ro`.

- **Protocolo de Segurança deste módulo:** [`SECURITY_PROTOCOL.md`](SECURITY_PROTOCOL.md)
- **Protocolo Global e Schema do Banco Dedicado:** [`../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md`](../AdminTools/docs/SECURITY_PROTOCOL_GLOBAL.md) | [`../AdminTools/database/schema_modules_db.sql`](../AdminTools/database/schema_modules_db.sql)
