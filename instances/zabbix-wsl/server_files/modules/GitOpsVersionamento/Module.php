<?php

namespace Modules\GitOpsVersionamento;

use APP;
use CMenu;
use CMenuItem;
use Modules\GitOpsVersionamento\Actions\AccessControlHelper;
use Zabbix\Core\CModule;

class Module extends CModule {

    public function init(): void {
        if (!APP::Component()->has('menu.main')) {
            return;
        }

        if (!AccessControlHelper::canViewHistory()) {
            return;
        }

        $menu = APP::Component()->get('menu.main');
        $canSettings = AccessControlHelper::canManageSettings();

        $gitopsMenu = (new CMenuItem(_('GITOps & Versionamento')))
            ->setIcon('zi-gitops');

        if ($canSettings) {
            // Roles com permissão administrativa veem o Histórico + submenu Configurações
            $subMenu = new CMenu();
            $subMenu->add(
                (new CMenuItem(_('Histórico de Commits')))->setAction('gitops.dashboard')
            );
            $subMenu->add(
                (new CMenuItem(_('Configurações')))->setAction('gitops.settings')
            );
            $gitopsMenu->setSubMenu($subMenu);
        } else {
            // Roles apenas de leitura abrem diretamente "Histórico de Commits & Alterações GitOps" sem submenu Configurações
            $gitopsMenu->setAction('gitops.dashboard');
        }

        if ($menu->find(_('Administration')) !== null) {
            $menu->insertBefore(_('Administration'), $gitopsMenu);
        } elseif ($menu->find('Administration') !== null) {
            $menu->insertBefore('Administration', $gitopsMenu);
        } else {
            $menu->add($gitopsMenu);
        }
    }
}
