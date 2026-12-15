<?php
/*
 * Arquivo: Module.php
 * Módulo Audit Plus - Inicialização e menu
 * Audit Plus Module - Bootstrap and menu registration
 *
 * Registra o Audit Plus como uma nova seção de topo no menu lateral do
 * Zabbix (mesmo padrão usado por SalaControle/Explorer), com um submenu de
 * 2º nível contendo as 9 telas do módulo. Onde o pedido original previa um
 * 3º nível de menu (ex.: Atividades > Todas/Configuração/Eventos/Usuários),
 * essas opções viram abas internas (CTabView) dentro da própria tela — ver
 * includes/AuditPlusMenuTabs.php.
 */

namespace Modules\AuditPlus;

use Zabbix\Core\CModule;
use APP;
use CMenuItem;
use CController;

class Module extends CModule
{
    public function init(): void
    {
        $menu_item = (new CMenuItem(_('Audit Plus')))
            ->setIcon('zi-reports');

        $menu_item->getSubMenu()
            ->add((new CMenuItem(_('Dashboard')))->setAction('auditplus.dashboard'))
            ->add((new CMenuItem(_('Atividades')))->setAction('auditplus.atividades'))
            ->add((new CMenuItem(_('Eventos')))->setAction('auditplus.eventos'))
            ->add((new CMenuItem(_('Configuração')))->setAction('auditplus.configuracao'))
            ->add((new CMenuItem(_('Usuários')))->setAction('auditplus.usuarios'))
            ->add((new CMenuItem(_('Linha do tempo')))->setAction('auditplus.timeline'))
            ->add((new CMenuItem(_('Comparar alterações')))->setAction('auditplus.comparar'))
            ->add((new CMenuItem(_('Anomalias')))->setAction('auditplus.anomalias'))
            ->add((new CMenuItem(_('Relatórios')))->setAction('auditplus.relatorios'));

        APP::Component()->get('menu.main')
            ->insertBefore(_('Reports'), $menu_item);
    }

    public function onBeforeAction(CController $action): void
    {
        // Sem lógica pré-ação nesta etapa.
    }

    public function onTerminate(CController $action): void
    {
        // Sem lógica pós-ação nesta etapa.
    }
}
