<?php
/**
 * Módulo SLA
 * SLA Module
 *
 * Este módulo exibe os SLAs do Zabbix com interface moderna de cards
 * This module displays Zabbix SLAs with a modern card interface
 */

namespace Modules\SLA;

use Zabbix\Core\CModule;
use APP;
use CMenuItem;
use CController;

class Module extends CModule {
    /**
     * Inicialização do módulo
     * Module initialization
     */
    public function init(): void {
        // Adicionar item no menu de Services
        $menu = APP::Component()->get('menu.main');
        $services = $menu->find(_('Services'));

        if ($services) {
            $services->getSubmenu()->add(
                (new CMenuItem(_('SLA - PROCERGS')))
                    ->setAction('sla.view')
            );
        }
    }

    /**
     * Executado antes de cada ação
     * Executed before each action
     */
    public function onBeforeAction(CController $action): void {
        // Lógica pré-ação se necessário
    }

    /**
     * Executado após cada ação
     * Executed after each action
     */
    public function onTerminate(CController $action): void {
        // Lógica pós-ação se necessário
    }
}
