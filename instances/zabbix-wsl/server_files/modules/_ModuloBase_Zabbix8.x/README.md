# Módulo Zabbix 8.0 - Base de Desenvolvimento

## Estrutura de Arquivos do Módulo

Conforme documentação oficial do Zabbix 8.0 ([Estrutura de arquivos do módulo](https://www.zabbix.com/documentation/8.0/en/devel/modules/file_structure)), todo o código relacionado a um módulo é armazenado em um único diretório dentro do diretório `modules` da instalação do frontend do Zabbix.

### Estrutura Obrigatória

```
modulo_nome/                     (obrigatório - diretório do módulo)
   manifest.json                 (obrigatório) - Metadados e definição de ação.
   Module.php                    - Inicialização do módulo e manipulação de eventos.
   actions/                      - Arquivos de controladores de ação.
       SomethingView.php
       SomethingCreate.php
       SomethingDelete.php
       data_export/
           ExportAsXml.php
           ExportAsExcel.php
   views/                        - Arquivos de visualização.
       example.something.view.php
       example.something.delete.php
   assets/                       - Arquivos adicionais para uso nas visualizações.
                                   Devem ser especificados em manifest.json.
       js/                       - Arquivos JavaScript usados nas visualizações.
           example.something.view.js.php
       css/                      - Arquivos CSS usados nas visualizações.
           example.something.css
        image.png                - Imagens usadas nas visualizações.
   ...
```

### Passos para Criar um Módulo

1. **Crie um novo diretório** para o módulo dentro de `zabbix/ui/modules/`
2. **Adicione o arquivo `manifest.json`** com os metadados do módulo
3. **Crie a pasta `views/`** e defina uma ou mais views do módulo
4. **Crie a pasta `actions/`** e defina uma ou mais actions do módulo
5. **Crie o arquivo `Module.php`** (ou `Widget.php` para widgets do dashboard) e defina as regras de inicialização e tratamento de eventos
6. **Crie a pasta `assets/`** para arquivos JavaScript (coloque em `assets/js`), estilos CSS (coloque em `assets/css`) ou quaisquer outros arquivos adicionais
7. **Certifique-se de especificar** as views, actions e arquivos de assets necessários no `manifest.json`
8. **Registre o módulo** no frontend do Zabbix e comece a usá-lo

> **Nota:** Você pode registrar e habilitar um módulo assim que criar o arquivo `manifest.json`. Depois que o módulo estiver habilitado, você poderá visualizar imediatamente todas as alterações feitas nos arquivos do módulo ao atualizar o frontend do Zabbix.

---

## Regras de Desenvolvimento

- Não pode armazenar credenciais de banco
- Não pode ter permissões de gravação no SO
- Não pode gravar direto no banco de dados do Zabbix
- Usar sempre a API para a comunicação com o Zabbix
- Senhas devem ser cadastradas em macros com o texto protegido
