<?php

namespace Modules\GitOpsVersionamento;

use APP;
use CMenu;
use CMenuItem;
use Modules\GitOpsVersionamento\Actions\AccessControlHelper;
use Modules\GitOpsVersionamento\Actions\GitOpsDb;
use Zabbix\Core\CModule;

class Module extends CModule {

    public function __construct(array $manifest, string $moduleid, string $relative_path) {
        parent::__construct($manifest, $moduleid, $relative_path);
        // Carrega o contexto bootstrap (moduleid + config) já hidratado pelo núcleo do Zabbix 8.0,
        // evitando chamadas a \API::Module()->get() (restrita a Super Admin) em sessões User/Admin.
        GitOpsDb::primeRuntimeModuleContext($moduleid, $this->getConfig());
    }

    public function init(): void {
        if (!APP::Component()->has('menu.main')) {
            return;
        }

        // Qualquer usuário que possua no mínimo permissão de visualização enxerga o menu, o Histórico e Ajuda & FAQ
        if (!AccessControlHelper::canViewHistory()) {
            return;
        }

        $menu = APP::Component()->get('menu.main');
        $canSettings = AccessControlHelper::canManageSettings();

        $gitopsMenu = (new CMenuItem(_('GITOps & Versionamento')))
            ->setIcon('zi-gitops');

        $subMenu = new CMenu();
        $subMenu->add(
            (new CMenuItem(_('Histórico de Commits')))->setAction('gitops.dashboard')
        );
        if ($canSettings) {
            $subMenu->add(
                (new CMenuItem(_('Configurações')))->setAction('gitops.settings')
            );
        }
        $subMenu->add(
            (new CMenuItem(_('Ajuda & FAQ')))->setAction('gitops.help')
        );
        $gitopsMenu->setSubMenu($subMenu);

        if ($menu->find(_('Administration')) !== null) {
            $menu->insertBefore(_('Administration'), $gitopsMenu);
        } elseif ($menu->find('Administration') !== null) {
            $menu->insertBefore('Administration', $gitopsMenu);
        } else {
            $menu->add($gitopsMenu);
        }
    }
}
