<?php

namespace Modules\AdminToolsSshTerminal;

use CController;
use Zabbix\Core\CModule;

/**
 * Submódulo "Ferramentas Administrativas - Terminal SSH" para Zabbix 8.0.
 *
 * Depende obrigatoriamente do módulo núcleo "Ferramentas Administrativas" (AdminTools):
 * o item de menu, as permissões granulares por usuário (ssh_terminal = write), as configurações
 * de host/porta/timeout padrão e a auditoria são controlados pelo AdminTools, evitando
 * exposição indiscriminada a usuários sem autorização explícita.
 */
class Module extends CModule {

    public const SUBMODULE_KEY = 'ssh_terminal';

    public function onBeforeAction(CController $action): void {
        if (!array_key_exists($action->getAction(), $this->getActions())) {
            return;
        }

        if (!class_exists('Modules\\AdminTools\\Module')
                || !\Modules\AdminTools\Module::hasModuleAccess()
                || !\Modules\AdminTools\Module::isSubmoduleEnabled(self::SUBMODULE_KEY)) {
            throw new \CAccessDeniedException();
        }
    }
}
