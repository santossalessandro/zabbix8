<?php

namespace Modules\CentroOperacoes;

use Zabbix\Core\CModule,
    APP,
    CMenuItem;

/**
 * Class Module
 *
 * @package Modules\CentroOperacoes
 */
class Module extends CModule
{
    public function init(): void
    {

             $menu = APP::Component()->get('menu.main');
        $monitoring = $menu->find(_('Monitoring'));

        if ($monitoring) {
            $monitoring->getSubmenu()->insertAfter(
                _('Problems'),
                (new CMenuItem(_('Centro de Operações - php')))
                    ->setAction('centrooperacoes.view')
            );
        }
    }
}
