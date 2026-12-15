<?php

namespace Modules\AiAssistant;

use APP;
use CMenuItem;
use CMenu;
use CWebUser;
use Zabbix\Core\CModule;

class Module extends CModule {

    public static function isPortuguese(): bool {
        $lang = '';
        if (class_exists('\CWebUser', false) && !empty(\CWebUser::$data['lang'])) {
            $lang = (string) \CWebUser::$data['lang'];
        }
        if ($lang === '' || $lang === 'default') {
            if (class_exists('\CSettingsHelper', false)) {
                try {
                    $lang = (string) \CSettingsHelper::getPublic(\CSettingsHelper::DEFAULT_LANG);
                } catch (\Throwable $e) {
                    $lang = '';
                }
            }
        }
        if ($lang === '' && class_exists('\CWebUser', false) && method_exists('\CWebUser', 'getLang')) {
            $lang = (string) \CWebUser::getLang();
        }
        return str_starts_with(strtolower(trim($lang)), 'pt');
    }

    public static function tr(string $pt, string $en): string {
        return self::isPortuguese() ? $pt : $en;
    }

    public function init(): void {
        if (!APP::Component()->has('menu.main')) {
            return;
        }

        $menu = APP::Component()->get('menu.main');

        if (CWebUser::getType() >= USER_TYPE_ZABBIX_ADMIN) {
            $ai_menu = (new CMenuItem(self::tr('Assistente de IA', 'AI Assistant')))
                ->setIcon('zi-ai-assistant');

            $sub_menu = new CMenu();
            $sub_menu->add(
                (new CMenuItem(self::tr('Configurações', 'Settings')))->setAction('ai.assistant.settings')
            );

            $ai_menu->setSubMenu($sub_menu);

            // Insere imediatamente antes de Administration / Administração (com fallback seguro)
            if ($menu->find(_('Administration')) !== null) {
                $menu->insertBefore(_('Administration'), $ai_menu);
            } elseif ($menu->find('Administration') !== null) {
                $menu->insertBefore('Administration', $ai_menu);
            } else {
                $menu->add($ai_menu);
            }
        }
    }
}
