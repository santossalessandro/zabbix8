<?php

namespace Modules\SalaControle;

use Zabbix\Core\CModule;
use APP;
use CMenuItem;
use CController;
use CWebUser;

class Module extends CModule {
    public function init(): void {
        // Add menu item inside Monitoring section
         APP::Component()->get('menu.main')
            ->insertBefore(
                _('Dashboards'),
                (new CMenuItem(_('Centro de Operações')))
                    ->setIcon('zi-monitoring')
                    ->setAction('problemas.ativos')
            );
    }

    public function onBeforeAction(CController $action): void
    {
        // Pre-action logic here if needed
    }

    public function onTerminate(CController $action): void
    {
        // Post-action logic here if needed
    }
}
