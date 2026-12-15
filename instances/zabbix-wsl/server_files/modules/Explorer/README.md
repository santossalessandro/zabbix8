# Módulo Explorer - Visualização de Hosts em Árvore

## Descrição

O módulo Explorer permite visualizar hosts do Zabbix em uma estrutura de árvore personalizada. A árvore pode ser montada manualmente, adicionando hosts ou criando pastas e subpastas.

## Funcionalidades

- **Visualização em Árvore**: Exibe hosts organizados em pastas e subpastas
- **Status em Tempo Real**: Mostra o status de cada host com indicadores coloridos
- **Cores das Pastas**: As pastas mudam de cor baseado no status dos hosts:
  - 🟢 **Verde**: Todos os hosts sem alertas
  - 🟡 **Amarelo**: Alguns hosts com alertas
  - 🔴 **Vermelho**: Todos os hosts com alertas críticos
- **Gerenciamento de Permissões**: Apenas usuários autorizados podem editar a árvore
- **Auto-refresh**: Atualização automática do status dos hosts
- **Persistência**: A estrutura da árvore é salva em arquivo JSON

## Instalação

1. Copie a pasta `Explorer` para `/usr/share/zabbix/ui/modules/ZABBIX.Widget/`
2. Certifique-se de que o diretório do módulo tem permissões de leitura/escrita:
   ```bash
   chmod -R 755 /usr/share/zabbix/ui/modules/ZABBIX.Widget/Explorer
   chown -R www-data:www-data /usr/share/zabbix/ui/modules/ZABBIX.Widget/Explorer  # ou o usuário do Zabbix
   chmod 755 /usr/share/zabbix/ui/modules/ZABBIX.Widget/Explorer
   ```
3. Acesse **Administração > Geral > Módulos** no Zabbix
4. Encontre o módulo "Explorer" e clique em "Habilitar"
5. O módulo aparecerá no menu **Monitoramento > Explorer**

> 💡 **Documentação Adicional:** Consulte a pasta `DOCS/` para materiais sobre migração, changelog e scripts de setup (deprecated)

## Configuração

### Arquivo config.php

Edite o arquivo `config.php` para configurar:

```php
return [
    // Usuários que podem editar a árvore
    'edit_users' => [
        'Admin',
        'usuario1',
        'usuario2',
    ],

    // Grupos de usuários com permissão de edição
    'edit_groups' => [
        'Zabbix administrators',
        'Operadores',
    ],

    // Intervalo de atualização do status (segundos)
    'refresh_interval' => 30,

    // Expandir todos os nós por padrão
    'expand_all_by_default' => false,

    // Mostrar contador de problemas nas pastas
    'show_problem_count' => true,
];
```

### Arquivo tree_data.json

Este arquivo armazena a estrutura da árvore em formato JSON. Todos os dados são persistidos aqui (sem banco de dados). Não edite manualmente - use a interface web.

**Localização:** `/usr/share/zabbix/ui/modules/ZABBIX.Widget/Explorer/tree_data.json`

**Backup automático:** Um backup é criado antes de cada atualização em `tree_data_backup.json`

## Uso

### Modo Leitura

Todos os usuários com acesso ao módulo podem:
- Visualizar a árvore de hosts
- Expandir/recolher pastas
- Ver o status de cada host
- Atualizar o status manualmente

### Modo Edição

Usuários com permissão de edição podem:
- Criar novas pastas e subpastas
- Adicionar hosts às pastas
- Renomear pastas e hosts
- Excluir itens da árvore
- Salvar alterações

### Ações Disponíveis

| Ação | Descrição |
|------|-----------|
| Nova Pasta | Cria uma pasta na raiz ou dentro de outra pasta |
| Adicionar Host | Busca e adiciona um host a uma pasta |
| Expandir Tudo | Expande todas as pastas |
| Recolher Tudo | Recolhe todas as pastas |
| Atualizar Status | Atualiza o status de todos os hosts |
| Salvar | Salva as alterações na árvore |

### Menu de Contexto

Clique com o botão direito em um item para acessar opções:
- **Adicionar Subpasta** (apenas em pastas)
- **Adicionar Host** (apenas em pastas)
- **Renomear**
- **Excluir**

## Estrutura de Arquivos

```
Explorer/
├── manifest.json          # Manifesto do módulo
├── Module.php             # Classe principal do módulo
├── config.php             # Configurações de permissão
├── tree_data.json         # Dados da árvore (gerado automaticamente)
├── README.md              # Esta documentação
├── actions/
│   ├── ExplorerView.php   # Action principal
│   ├── GetTree.php        # Obter dados da árvore
│   ├── SaveTree.php       # Salvar dados da árvore
│   ├── GetHostStatus.php  # Obter status dos hosts
│   └── SearchHosts.php    # Buscar hosts
├── views/
│   └── explorer.view.php  # View principal
└── assets/
    ├── css/
    │   └── explorer.css   # Estilos
    └── js/
        └── explorer.js    # JavaScript
```

## Cores de Status

| Cor | Significado |
|-----|-------------|
| 🟢 Verde | Host sem problemas |
| 🟡 Amarelo | Host com alertas de severidade média |
| 🔴 Vermelho | Host com alertas críticos |
| 🔵 Azul | Host com alertas informativos |
| ⚫ Cinza | Host desabilitado ou status desconhecido |

## Troubleshooting

### 🚨 ERRO ao Salvar em Produção?

Se você está vendo erro como:
```
ERRO - Nenhuma estratégia de escrita funcionou!
is_writable: (vazio)
```

**👉 Consulte imediatamente: [`DOCS/00_COMECE_AQUI.md`](DOCS/00_COMECE_AQUI.md)**

Temos documentação completa com:
- 📖 Menu visual com cenários rápidos
- ⚡ Solução em 30 segundos (99% é SELinux)
- 🌳 Árvore de decisão para diagnóstico
- 🛠️ Scripts automáticos de fix
- 📊 Checklist completa

**Dica rápida:** Se `is_writable=FALSE` com perms=0755 → **99% é SELinux**

```bash
sudo semanage fcontext -a -t httpd_sys_rw_content_t "/usr/share/zabbix/ui/modules/Explorer(/.*)?"
sudo restorecon -R /usr/share/zabbix/ui/modules/Explorer
sudo systemctl restart php-fpm
```

---

### O módulo não aparece no menu
1. Verifique se o módulo está habilitado em Administração > Módulos
2. Limpe o cache do navegador
3. Verifique as permissões de arquivo

### Não consigo editar a árvore
1. Verifique se seu usuário está listado em `config.php`
2. Verifique se seu grupo de usuário está listado em `config.php`

### Erro ao salvar a árvore
1. ⚠️ **Verifique permissões de escrita:**
   ```bash
   ls -la /usr/share/zabbix/ui/modules/ZABBIX.Widget/Explorer/
   chmod 755 /usr/share/zabbix/ui/modules/ZABBIX.Widget/Explorer
   chown www-data:www-data /usr/share/zabbix/ui/modules/ZABBIX.Widget/Explorer
   ```
2. Verifique o arquivo `tree_data.json` - ele será criado automaticamente na primeira edição
3. Consulte os logs do Zabbix para erros detalhados

### Hosts não aparecem na busca
1. Verifique se seu usuário tem permissão para visualizar os hosts
2. Digite pelo menos 2 caracteres na busca

## Especificações Técnicas

### Armazenamento de Dados
- **Tipo:** Arquivos JSON (não requer banco de dados)
- **Localização:** `/usr/share/zabbix/ui/modules/ZABBIX.Widget/Explorer/`
- **Arquivos:**
  - `tree_data.json` - Estrutura da árvore atual
  - `tree_data_backup.json` - Último backup automático
  - `config.php` - Configurações de permissão

### Performance
- Zero overhead de banco de dados
- Leitura/escrita rápida de arquivo
- Sem replicação ou sincronização necessária
- Adequado para até milhares de nós na árvore

## Changelog

### v1.1 (2026-02-09)
- ✨ Migração completa para armazenamento baseado em arquivo JSON
- 🗑️ Removido suporte a banco de dados (simplificação)
- 🔄 Backup automático mantido
- 📦 Redução de dependências

### v1.0 (2024-12-19)
- Lançamento inicial
- Visualização em árvore com pastas e hosts
- Sistema de permissões por usuário/grupo
- Indicadores de status coloridos
- Auto-refresh configurável
- Menu de contexto para edição rápida

## Autor

PROCERGS - Companhia de Processamento de Dados do Estado do Rio Grande do Sul

## Licença

Este módulo é parte do sistema Zabbix e segue a mesma licença.
