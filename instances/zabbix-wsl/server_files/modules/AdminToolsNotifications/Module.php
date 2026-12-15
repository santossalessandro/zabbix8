<?php

namespace Modules\AdminToolsNotifications;

use CController;
use Zabbix\Core\CModule;

/**
 * Submódulo "Ferramentas Administrativas - Central de Notificações".
 *
 * Depende obrigatoriamente do módulo núcleo "Ferramentas Administrativas" (AdminTools): o menu, as permissões, as aprovações e as
 * configurações deste submódulo são gerenciados pelo núcleo em Ferramentas Administrativas > Configurações.
 */
class Module extends CModule {

    public const SUBMODULE_KEY = 'notifications';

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
