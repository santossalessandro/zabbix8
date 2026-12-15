# Módulo Centro de Operações para Zabbix

Este módulo simples integra a página do "Portal do Centro de Operação" diretamente na interface do Zabbix.

##  Funcionalidade

- Adiciona um item de menu "Centro de Operações" no Zabbix.
- Carrega a página `http://localhost/portal_centro_operacao` em um iframe que ocupa todo o espaço disponível.
- Inclui um mecanismo de fallback para abrir a página em uma nova aba caso o iframe falhe.

## Instalação

1.  Copie a pasta `CentroOperacoes` para o diretório de módulos do Zabbix:
    ```bash
    cp -r CentroOperacoes /usr/share/zabbix/modules/
    ```

2.  Ajuste as permissões do diretório:
    ```bash
    chown -R www-data:www-data /usr/share/zabbix/modules/CentroOperacoes
    ```
    *Nota: O usuário/grupo `www-data` pode variar dependendo da sua distribuição Linux (ex: `apache` ou `nginx`).*

3.  Recarregue o frontend do Zabbix para que o novo menu apareça.
