<?php
/**
 * Módulo Explorer - Visualização de Hosts em Árvore
 * Explorer Module - Tree View for Hosts
 */

namespace Modules\Explorer;

use Zabbix\Core\CModule;
use APP;
use CMenuItem;
use CController;
use CWebUser;

class Module extends CModule {
    
    /**
     * Inicialização do módulo
     * Module initialization
     */
    public function init(): void {
        // Adiciona item de menu na seção Monitoring
        APP::Component()->get('menu.main')
            ->insertBefore(
                _('Dashboards'),
                (new CMenuItem(_('Explorer')))
                    ->setIcon('zi-services')
                    ->setAction('explorer.view')
            );
    }

    /**
     * Lógica pré-ação
     * Pre-action logic
     */
    public function onBeforeAction(CController $action): void {
        // Lógica pré-ação se necessário
    }

    /**
     * Lógica pós-ação
     * Post-action logic
     */
    public function onTerminate(CController $action): void {
        // Lógica pós-ação se necessário
    }
}
