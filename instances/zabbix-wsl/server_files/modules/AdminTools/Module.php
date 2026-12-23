<?php
namespace Modules\AdminTools;

use APP;
use CController;
use Modules\AdminTools\Actions\ApprovalService;
use Zabbix\Core\CModule;

class AdminToolsBadgeMenuItem extends \CMenuItem {
    private ?\CSpan $badge = null;

    public function setAdminToolsBadge(int $count, bool $is_parent = false): self {
        $this->badge = \Modules\AdminTools\Actions\BadgeService::createBadgeSpan($count, $is_parent);
        if ($this->badge !== null && method_exists($this, 'setLabelSuffix')) {
            $this->setLabelSuffix($this->badge);
        }
        return $this;
    }

    public function getAdminToolsBadge(): ?\CSpan {
        return $this->badge;
    }

    public function toString($destroy = true) {
        if (method_exists($this, 'setLabelSuffix')) {
            return parent::toString($destroy);
        }

        $html = parent::toString($destroy);
        if ($this->badge === null) {
            return $html;
        }

        $label = htmlspecialchars($this->getLabel(), ENT_NOQUOTES, 'UTF-8');
        if (strpos($html, '>'.$label.'</a>') !== false) {
            return str_replace('>'.$label.'</a>', '>'.$label.$this->badge->toString().'</a>', $html);
        }

        $pattern = '/(>'.preg_quote($label, '/').')(\s*<\/a>)/u';
        if (preg_match($pattern, $html)) {
            return preg_replace($pattern, '$1'.$this->badge->toString().'$2', $html, 1);
        }

        return preg_replace('/<\/a>/', $this->badge->toString().'</a>', $html, 1);
    }
}

class Module extends CModule {
    /**
     * Submódulos dependentes do AdminTools (cada um é um módulo Zabbix próprio, habilitado em
     * Administration > General > Modules). Seções não listadas aqui (settings, general, permissions)
     * pertencem ao núcleo e estão sempre disponíveis.
     */
    public const SUBMODULES = [
        'discovery' => [
            'id' => 'admin.tools.discovery', 'namespace' => 'AdminToolsDiscovery',
            'name' => 'Descoberta de Hosts', 'sections' => ['discovery']
        ],
        'homologacao' => [
            'id' => 'admin.tools.homologacao', 'namespace' => 'AdminToolsHomologacao',
            'name' => 'Hosts em Homologação', 'sections' => ['homologacao']
        ],
        'trigger_review' => [
            'id' => 'admin.tools.trigger.review', 'namespace' => 'AdminToolsTriggerReview',
            'name' => 'Revisão de Triggers', 'sections' => ['trigger_review']
        ],
        'hosts' => [
            'id' => 'admin.tools.hosts', 'namespace' => 'AdminToolsHosts',
            'name' => 'Hosts', 'sections' => ['host_editor', 'host_importer', 'host_trash']
        ],
        'templates' => [
            'id' => 'admin.tools.templates', 'namespace' => 'AdminToolsTemplates',
            'name' => 'Templates', 'sections' => ['template_editor', 'template_importer', 'template_trash']
        ],
        'maps' => [
            'id' => 'admin.tools.maps', 'namespace' => 'AdminToolsMaps',
            'name' => 'Maps', 'sections' => ['map_editor', 'map_importer']
        ],
        'audit' => [
            'id' => 'admin.tools.audit', 'namespace' => 'AdminToolsAudit',
            'name' => 'Auditoria', 'sections' => ['audit', 'audit_general', 'audit_reports']
        ],
        'notifications' => [
            'id' => 'admin.tools.notifications', 'namespace' => 'AdminToolsNotifications',
            'name' => 'Central de Notificações', 'sections' => ['notifications']
        ],
        'solicitations' => [
            'id' => 'admin.tools.requests', 'namespace' => 'AdminToolsRequests',
            'name' => 'Painel de Solicitações', 'sections' => ['solicitations', 'approver', 'approvals']
        ],
        'ssh_terminal' => [
            'id' => 'admin.tools.ssh.terminal', 'namespace' => 'AdminToolsSshTerminal',
            'name' => 'Terminal SSH', 'sections' => ['ssh_terminal']
        ],
        'user_control' => [
            'id' => 'admin.tools.user.control', 'namespace' => 'AdminToolsUserControl',
            'name' => 'Controle de Usuários', 'sections' => ['user_control']
        ],
        'server_admin' => [
            'id' => 'admin.tools.server.admin', 'namespace' => 'AdminToolsServerAdmin',
            'name' => 'Administração do Servidor', 'sections' => ['server_admin']
        ]
    ];

    private static ?bool $moduleAccessCache = null;
    private static ?bool $isAdminCache = null;
    private static ?array $permissionsCache = null;
    private static array $userPermissionCache = [];
    private static array $submoduleEnabledCache = [];

    public static function clearCache(): void {
        self::$moduleAccessCache = null;
        self::$isAdminCache = null;
        self::$permissionsCache = null;
        self::$userPermissionCache = [];
        self::$submoduleEnabledCache = [];
        self::$submoduleEnableOrderCache = null;
    }

    public static function dataDir(): string {
        return __DIR__.'/data';
    }

    /**
     * Detecta se o idioma ativo do usuário (ou padrão do Zabbix) é Português (pt_BR / pt_PT).
     */
    public static function isPortuguese(): bool {
        $lang = '';
        if (class_exists('\CWebUser', false) && !empty(\CWebUser::$data['lang'])) {
            $lang = (string) \CWebUser::$data['lang'];
        }
        if ($lang === '' || $lang === 'default') {
            if (class_exists('\CSettingsHelper', false)) {
                try {
                    $lang = (string) \CSettingsHelper::getPublic(\CSettingsHelper::DEFAULT_LANG);
                }
                catch (\Throwable $e) {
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

    /**
     * Um submódulo está disponível quando está habilitado (e carregado para o papel do usuário) no Zabbix.
     */
    public static function isSubmoduleEnabled(string $key): bool {
        if (!isset(self::SUBMODULES[$key])) {
            return false;
        }
        if (array_key_exists($key, self::$submoduleEnabledCache)) {
            return self::$submoduleEnabledCache[$key];
        }

        $enabled = false;
        try {
            $enabled = APP::ModuleManager()->getModule(self::SUBMODULES[$key]['id']) !== null;
        }
        catch (\Throwable $e) {
            $enabled = false;
        }

        self::$submoduleEnabledCache[$key] = $enabled;
        return $enabled;
    }

    public static function getSubmoduleKeyForSection(string $section): ?string {
        foreach (self::SUBMODULES as $key => $submodule) {
            if (in_array($section, $submodule['sections'], true)) {
                return $key;
            }
        }
        return null;
    }

    public static function isSectionAvailable(string $section): bool {
        $key = self::getSubmoduleKeyForSection($section);
        return $key === null || self::isSubmoduleEnabled($key);
    }

    public static function getAvailableSections(array $sections): array {
        return array_values(array_filter($sections, static fn($section): bool => self::isSectionAvailable((string) $section)));
    }

    public static function hasModuleAccess(): bool {
        if (self::$moduleAccessCache !== null) {
            return self::$moduleAccessCache;
        }

        self::$moduleAccessCache = false;
        if (!class_exists('CWebUser', false) || empty(\CWebUser::$data['userid'])) {
            return false;
        }

        // Exige estritamente a Role "Super Admin" do Zabbix (USER_TYPE_SUPER_ADMIN).
        // A visibilidade dos menus é controlada em seguida por Administradores do Módulo
        // (module_admin_groups / module_admin_users) e permissões granulares por seção.
        if ((int) (\CWebUser::$data['type'] ?? 0) !== USER_TYPE_SUPER_ADMIN) {
            return false;
        }

        self::$moduleAccessCache = true;
        return true;
    }

    public static function defaultMenuOrder(): array {
        return ['discovery', 'homologacao', 'trigger_review', 'hosts', 'templates', 'maps', 'audit', 'notifications', 'solicitations', 'ssh_terminal', 'user_control', 'server_admin', 'settings'];
    }

    public static function getUserMenuOrder(): array {
        $username = \Modules\AdminTools\Actions\BadgeService::currentUser();
        $views = \Modules\AdminTools\Actions\BadgeService::loadUserViews();
        $allowed = self::defaultMenuOrder();
        $saved = is_array($views[$username]['menu_order'] ?? null)
            ? $views[$username]['menu_order'] : [];

        // Mapeia chaves legadas como host_editor para o novo menu pai hosts
        $saved = array_map(static fn($item) => $item === 'host_editor' ? 'hosts' : (string) $item, $saved);

        $saved_clean = array_values(array_intersect($saved, $allowed));
        if (!in_array('maps', $saved_clean, true)) {
            $tpl_idx = array_search('templates', $saved_clean, true);
            if ($tpl_idx !== false) {
                array_splice($saved_clean, $tpl_idx + 1, 0, 'maps');
            } else {
                $saved_clean[] = 'maps';
            }
        }

        return array_values(array_unique(array_merge(
            $saved_clean,
            $allowed
        )));
    }

    public static function saveUserMenuOrder(array $order): bool {
        $allowed = self::defaultMenuOrder();
        $order = array_map(static fn($item) => $item === 'host_editor' ? 'hosts' : (string) $item, $order);
        $order = array_values(array_unique(array_intersect($order, $allowed)));
        $order = array_values(array_unique(array_merge($order, $allowed)));
        $username = \Modules\AdminTools\Actions\BadgeService::currentUser();
        $views = \Modules\AdminTools\Actions\BadgeService::loadUserViews(true);
        $views[$username]['menu_order'] = $order;
        return \Modules\AdminTools\Actions\BadgeService::saveUserViews($views);
    }

    private static ?array $submoduleEnableOrderCache = null;

    private static function submoduleSettingsSections(string $submoduleKey): array {
        $map = [
            'discovery'      => ['discovery'],
            'homologacao'    => ['homologacao'],
            'trigger_review' => ['trigger_review'],
            'hosts'          => ['host_editor'],
            'templates'      => ['template_editor', 'template_trash', 'template_importer'],
            'maps'           => ['map_editor', 'map_importer'],
            'audit'          => ['audit'],
            'notifications'  => ['notifications'],
            'solicitations'  => ['solicitations'],
            'ssh_terminal'   => ['ssh_terminal'],
            'user_control'   => ['user_control'],
            'server_admin'   => ['server_admin']
        ];
        return $map[$submoduleKey] ?? [];
    }

    /**
     * Consulta (best-effort) o timestamp de habilitação de submódulos no auditlog nativo do Zabbix
     * para semear a ordem inicial quando vários submódulos já estão ativos antes da primeira sincronização.
     *
     * @param array $submoduleKeys
     * @return array<string, int>
     */
    private static function fetchSubmoduleEnableTimestamps(array $submoduleKeys): array {
        $timestamps = [];
        if (empty($submoduleKeys) || !class_exists('\API', false)) {
            return $timestamps;
        }
        // Em Zabbix 8.0, CAuditLog::get exige USER_TYPE_SUPER_ADMIN; evita banner de erro para User/Admin
        if (!class_exists('\CWebUser', false) || !defined('USER_TYPE_SUPER_ADMIN')
                || (int) (\CWebUser::$data['type'] ?? 0) !== USER_TYPE_SUPER_ADMIN) {
            return $timestamps;
        }
        $idToKey = [];
        foreach ($submoduleKeys as $key) {
            if (!empty(self::SUBMODULES[$key]['id'])) {
                $idToKey[(string) self::SUBMODULES[$key]['id']] = $key;
            }
        }
        if (empty($idToKey)) {
            return $timestamps;
        }
        try {
            $logs = \API::AuditLog()->get([
                'output'    => ['clock', 'resourcename', 'details'],
                'filter'    => [
                    'resourcetype' => 39, // CAudit::RESOURCE_MODULE
                    'action'       => 1   // CAudit::ACTION_UPDATE
                ],
                'sortfield' => 'clock',
                'sortorder' => 'DESC',
                'limit'     => 200
            ]);
            foreach ((array) $logs as $row) {
                $resName = (string) ($row['resourcename'] ?? '');
                if (!isset($idToKey[$resName])) {
                    continue;
                }
                $key = $idToKey[$resName];
                if (isset($timestamps[$key])) {
                    continue; // já capturamos a habilitação mais recente
                }
                $details = (string) ($row['details'] ?? '');
                if (strpos($details, '"module.status":["update","1","0"]') !== false) {
                    $timestamps[$key] = (int) ($row['clock'] ?? 0);
                }
            }
        } catch (\Throwable $e) {
        }
        return $timestamps;
    }

    /**
     * Mantém e retorna a ordem exata em que os submódulos ativos foram habilitados.
     * - Remove submódulos desabilitados (se reabilitados depois, entram no final).
     * - Acrescenta submódulos recém-habilitados ao final, preservando a ordem dos anteriores.
     * - Só persiste no banco quando houver alteração real no conjunto/ordem.
     *
     * @return array<int, string>
     */
    public static function syncSubmoduleEnableOrder(): array {
        if (self::$submoduleEnableOrderCache !== null) {
            return self::$submoduleEnableOrderCache;
        }

        $enabledKeys = [];
        foreach (array_keys(self::SUBMODULES) as $key) {
            if (self::isSubmoduleEnabled($key)) {
                $enabledKeys[] = $key;
            }
        }

        $config = ApprovalService::loadConfig();
        $saved = is_array($config['submodule_enable_order'] ?? null)
            ? array_values(array_map('strval', $config['submodule_enable_order']))
            : [];

        // Mantém somente os que seguem habilitados, preservando a ordem de habilitação
        $current = array_values(array_unique(array_intersect($saved, $enabledKeys)));
        $newlyEnabled = array_values(array_diff($enabledKeys, $current));

        if (count($newlyEnabled) > 1) {
            $timestamps = self::fetchSubmoduleEnableTimestamps($newlyEnabled);
            $fallbackPos = array_flip($newlyEnabled);
            usort($newlyEnabled, static function (string $a, string $b) use ($timestamps, $fallbackPos): int {
                $ta = $timestamps[$a] ?? PHP_INT_MAX;
                $tb = $timestamps[$b] ?? PHP_INT_MAX;
                if ($ta !== $tb) {
                    return $ta <=> $tb;
                }
                return ($fallbackPos[$a] ?? 0) <=> ($fallbackPos[$b] ?? 0);
            });
        }

        $finalOrder = array_values(array_merge($current, $newlyEnabled));
        if ($finalOrder !== $saved) {
            $config['submodule_enable_order'] = $finalOrder;
            ApprovalService::saveConfig($config);
        }

        self::$submoduleEnableOrderCache = $finalOrder;
        return $finalOrder;
    }

    public static function defaultSettingsOrder(): array {
        $enabledSubmodules = self::syncSubmoduleEnableOrder();
        $order = ['general', 'permissions'];

        foreach ($enabledSubmodules as $subKey) {
            foreach (self::submoduleSettingsSections($subKey) as $sec) {
                if (!in_array($sec, $order, true)) {
                    $order[] = $sec;
                }
            }
        }

        foreach (array_keys(self::SUBMODULES) as $subKey) {
            foreach (self::submoduleSettingsSections($subKey) as $sec) {
                if (!in_array($sec, $order, true)) {
                    $order[] = $sec;
                }
            }
        }

        return $order;
    }

    public static function getUserSettingsOrder(): array {
        $username = \Modules\AdminTools\Actions\BadgeService::currentUser();
        $views = \Modules\AdminTools\Actions\BadgeService::loadUserViews();
        $defaultOrder = self::defaultSettingsOrder();
        $saved = is_array($views[$username]['settings_tabs_order'] ?? null)
            ? array_values(array_intersect(array_map('strval', $views[$username]['settings_tabs_order']), $defaultOrder))
            : [];

        if (empty($saved)) {
            return $defaultOrder;
        }

        // Mantém Configurações Gerais (1ª) e Permissionamento (2ª) sempre fixos,
        // preservando a ordem manual das demais abas e acrescentando novas habilitadas.
        $rest = array_values(array_diff(
            array_values(array_unique(array_merge($saved, $defaultOrder))),
            ['general', 'permissions']
        ));
        return array_merge(['general', 'permissions'], $rest);
    }

    public static function saveUserSettingsOrder(array $order): bool {
        $allowed = self::defaultSettingsOrder();
        $clean = array_values(array_unique(array_intersect(array_map('strval', $order), $allowed)));
        $username = \Modules\AdminTools\Actions\BadgeService::currentUser();
        $views = \Modules\AdminTools\Actions\BadgeService::loadUserViews(true);
        $views[$username]['settings_tabs_order'] = $clean;
        return \Modules\AdminTools\Actions\BadgeService::saveUserViews($views);
    }

    private static function menuItem(string $label): AdminToolsBadgeMenuItem {
        return new AdminToolsBadgeMenuItem($label);
    }

    public static function isModuleAdmin(): bool {
        if (!self::hasModuleAccess()) {
            return false;
        }
        if (self::$isAdminCache !== null) {
            return self::$isAdminCache;
        }

        if (!class_exists('CWebUser', false) || empty(\CWebUser::$data)) {
            self::$isAdminCache = false;
            return false;
        }

        $config = ApprovalService::loadConfig();
        $admin_users = [];
        foreach ((array) ($config['module_admin_users'] ?? []) as $usernames) {
            foreach (explode(',', (string) $usernames) as $user) {
                $user = trim($user);
                if ($user !== '') {
                    $admin_users[] = $user;
                }
            }
        }
        $admin_groups = [];
        foreach ((array) ($config['module_admin_groups'] ?? []) as $group_ids) {
            foreach (explode(',', (string) $group_ids) as $group_id) {
                $group_id = trim($group_id);
                if ($group_id !== '') {
                    $admin_groups[] = $group_id;
                }
            }
        }
        $username = (string) (\CWebUser::$data['username'] ?? \CWebUser::$data['alias'] ?? '');
        $userid = (string) (\CWebUser::$data['userid'] ?? '');

        // Fallback anti-lockout: apenas se nenhum usuário nem grupo administrador estiver configurado.
        if (empty($admin_users) && empty($admin_groups)) {
            self::$isAdminCache = ((int) (\CWebUser::$data['type'] ?? 0) === USER_TYPE_SUPER_ADMIN);
            return self::$isAdminCache;
        }

        if (($username !== '' && in_array($username, $admin_users, true))
            || ($userid !== '' && in_array($userid, $admin_users, true))) {
            self::$isAdminCache = true;
            return true;
        }
        if (!$admin_groups || empty(\CWebUser::$data['userid']) || !class_exists('API', false)) {
            self::$isAdminCache = false;
            return false;
        }

        try {
            $groups = \API::UserGroup()->get([
                'output' => ['usrgrpid'],
                'userids' => [(int) \CWebUser::$data['userid']]
            ]);
            foreach ($groups as $group) {
                if (in_array((string) ($group['usrgrpid'] ?? ''), $admin_groups, true)) {
                    self::$isAdminCache = true;
                    return true;
                }
            }
        }
        catch (\Throwable $e) {
            self::$isAdminCache = false;
            return false;
        }

        self::$isAdminCache = false;
        return false;
    }

    public static function getAdminMenus(): array {
        if (!self::hasModuleAccess()) {
            return [];
        }
        $menus = self::getAvailableSections(['discovery', 'homologacao', 'trigger_review', 'host_editor', 'host_trash', 'host_importer', 'template_editor', 'template_trash', 'template_importer', 'map_editor', 'map_importer', 'audit', 'notifications', 'solicitations', 'ssh_terminal', 'user_control', 'server_admin']);
        if (self::isModuleAdmin()) {
            return $menus;
        }
        if (!class_exists('\CWebUser', false) || empty(\CWebUser::$data)) {
            return [];
        }
        $username = (string) (\CWebUser::$data['username'] ?? \CWebUser::$data['alias'] ?? '');
        if ($username === '') {
            return [];
        }
        $config = ApprovalService::loadConfig();
        $admin_menus = [];
        foreach ($menus as $menu) {
            if (self::isInPermissionRole($config, $menu, 'admins', $username)) {
                $admin_menus[] = $menu;
            }
        }
        return $admin_menus;
    }

    public static function isAnyMenuAdmin(): bool {
        return !empty(self::getAdminMenus());
    }

    public static function isMenuAdmin(string $menu): bool {
        return in_array($menu, self::getAdminMenus(), true);
    }

    public static function getUserPermission(string $section): string {
        if (!self::hasModuleAccess() || !self::isSectionAvailable($section)) {
            return 'none';
        }
        if (!class_exists('\CWebUser', false) || !\CWebUser::$data) {
            return 'none';
        }

        $username = (string) (\CWebUser::$data['username'] ?? \CWebUser::$data['alias'] ?? '');
        if ($username === '') {
            return 'none';
        }

        if (isset(self::$userPermissionCache[$username][$section])) {
            return self::$userPermissionCache[$username][$section];
        }

        if (self::$permissionsCache === null) {
            $decoded = \Modules\AdminTools\Actions\ModulesDb::getStore('permissions', []);
            self::$permissionsCache = is_array($decoded) ? $decoded : [];
        }

        $permissions = self::$permissionsCache;
        $config = ApprovalService::loadConfig();

        // 1. Administradores do Módulo possuem acesso total ('full') em qualquer seção
        if (self::isModuleAdmin()) {
            self::$userPermissionCache[$username][$section] = 'full';
            return 'full';
        }

        // 2. Acesso à tela de Configurações do Módulo:
        // Administradores de menus individuais possuem acesso ('write') para gerenciar as configurações básicas dos menus que administram.
        if ($section === 'settings') {
            if (self::isAnyMenuAdmin()) {
                $perm = 'write';
            } else {
                $perm = 'none';
            }
            self::$userPermissionCache[$username][$section] = $perm;
            return $perm;
        }

        // 2. Regra individual explícita para o usuário (permissions.json / matriz) tem maior precedência
        if (isset($permissions[$username][$section])) {
            $individual_permission = (string) $permissions[$username][$section];
            if (in_array($individual_permission, ['none', 'read', 'write', 'full'], true)) {
                self::$userPermissionCache[$username][$section] = $individual_permission;
                return $individual_permission;
            }
        }

        // 3. Regras configuradas por Menu (menu_permissions): Administradores, Editores e Visualizadores
        if (self::isInPermissionRole($config, $section, 'admins', $username)) {
            $perm = 'full';
        } elseif (self::isInPermissionRole($config, $section, 'editors', $username)) {
            $perm = 'write';
        } elseif (self::isInPermissionRole($config, $section, 'viewers', $username)) {
            $perm = 'read';
        } elseif ($section === 'host_trash' && !self::hasMenuPermissions($config, 'host_trash')) {
            // Fallback para herdar de host_editor apenas se não houver permissões específicas de menu configuradas
            $perm = self::getUserPermission('host_editor');
        } elseif ($section === 'template_trash' && !self::hasMenuPermissions($config, 'template_trash')) {
            // Fallback para herdar de template_editor apenas se não houver permissões específicas de menu configuradas
            $perm = self::getUserPermission('template_editor');
        } else {
            // 4. Se o usuário não estiver em nenhum papel configurado para este menu, aplica a permissão padrão (none)
            $default = (string) ($config['default_permissions'][$section] ?? 'none');
            $perm = in_array($default, ['none', 'read', 'write', 'full'], true) ? $default : 'none';
        }

        self::$userPermissionCache[$username][$section] = $perm;
        return $perm;
    }

    private static function hasMenuPermissions(array $config, string $section): bool {
        $menu = (array) ($config['menu_permissions'][$section] ?? []);
        foreach (['viewers', 'editors', 'admins'] as $role) {
            if (!empty($menu[$role.'_users']) || !empty($menu[$role.'_groups']) || !empty($menu[$role])) {
                return true;
            }
        }
        return false;
    }

    private static function isInPermissionRole(array $config, string $section, string $role, string $username): bool {
        $menu = (array) ($config['menu_permissions'][$section] ?? []);
        $configured_users = array_map('strval', (array) ($menu[$role.'_users'] ?? $menu[$role] ?? []));
        $userid = (string) (\CWebUser::$data['userid'] ?? '');
        if (in_array($username, $configured_users, true) || ($userid !== '' && in_array($userid, $configured_users, true))) {
            return true;
        }
        $configured_groups = array_map('strval', (array) ($menu[$role.'_groups'] ?? []));
        if (empty($configured_groups) || !class_exists('API', false) || empty(\CWebUser::$data['userid'])) {
            return false;
        }
        try {
            foreach (\API::UserGroup()->get([
                'output' => ['usrgrpid'],
                'userids' => [(int) \CWebUser::$data['userid']]
            ]) as $group) {
                if (in_array((string) ($group['usrgrpid'] ?? ''), $configured_groups, true)) {
                    return true;
                }
            }
        }
        catch (\Throwable $e) {
            return false;
        }
        return false;
    }

    public static function checkAccess(string $section, string $required = 'read'): bool {
        $perm = self::getUserPermission($section);
        if ($perm === 'none') {
            return false;
        }

        if ($required === 'read') {
            return in_array($perm, ['read', 'write', 'full'], true);
        }
        if ($required === 'write') {
            return in_array($perm, ['write', 'full'], true);
        }
        if ($required === 'full') {
            return $perm === 'full';
        }

        return false;
    }

    public static function readOnlyGuard(string $section): \CTag {
        $csrf_name = defined('CSRF_TOKEN_NAME') ? CSRF_TOKEN_NAME : '_csrf_token';
        $csrf_token = class_exists('\CCsrfTokenHelper') ? \CCsrfTokenHelper::get('admin.tools.post') : '';
        $script = 'window.__ADMIN_TOOLS_CSRF__ = ' . json_encode([
            'name'  => $csrf_name,
            'token' => $csrf_token
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ";\n";

        if (!self::checkAccess($section, 'write')) {
            $button_mode = ApprovalService::loadConfig()['viewer_action_buttons'] ?? 'disabled';
            $button_mode = $button_mode === 'hidden' ? 'hidden' : 'disabled';
            $ro_script = <<<'JS'
document.addEventListener('DOMContentLoaded', function() {
    const message = 'Para ter acesso a essa função, solicite a permissão a um administrador do módulo';
    const ignored = '.filter-forms button, .filter-container button, .multiselect-button, .btn-filter, .btn-reset, button[name^="ack_"], button[name^="mark_read"]';
    document.querySelectorAll('button').forEach(function(button) {
        if (button.matches(ignored) || button.disabled) {
            return;
        }
        button.classList.add('admintools-readonly-control');
        if (__BUTTON_MODE__ === 'hidden') {
            button.style.display = 'none';
            return;
        }
        button.style.opacity = '0.45';
        button.style.cursor = 'not-allowed';
        button.addEventListener('click', function(event) {
            event.preventDefault();
            event.stopImmediatePropagation();
            alert(message);
            return false;
        }, true);
    });
});
JS;
            $script .= str_replace('__BUTTON_MODE__', json_encode($button_mode), $ro_script);
        }

        return new \CTag('script', true, $script);
    }

    /**
     * Avalia se as tags de um host satisfazem uma lista de condições de filtro (estilo nativo do Zabbix).
     *
     * @param array $host_tags   Tags do host: [['tag' => ..., 'value' => ...], ...]
     * @param array $filter_tags Condições do filtro: [['tag' => ..., 'operator' => ..., 'value' => ...], ...]
     * @param int   $evaltype    TAG_EVAL_TYPE_AND_OR ou TAG_EVAL_TYPE_OR
     */
    public static function hostMatchesTagFilter(array $host_tags, array $filter_tags, int $evaltype): bool {
        $filter_tags = array_values(array_filter($filter_tags, static fn($t) => $t['tag'] !== ''));

        if (!$filter_tags) {
            return true;
        }

        $results = [];

        foreach ($filter_tags as $condition) {
            $tag_name = $condition['tag'];
            $operator = (int) $condition['operator'];
            $value = $condition['value'];

            $matching = array_filter($host_tags, static fn($t) => $t['tag'] === $tag_name);

            switch ($operator) {
                case TAG_OPERATOR_EXISTS:
                    $match = (bool) $matching;
                    break;
                case TAG_OPERATOR_NOT_EXISTS:
                    $match = !$matching;
                    break;
                case TAG_OPERATOR_EQUAL:
                    $match = false;
                    foreach ($matching as $t) {
                        if ($t['value'] === $value) { $match = true; break; }
                    }
                    break;
                case TAG_OPERATOR_NOT_EQUAL:
                    $match = true;
                    foreach ($matching as $t) {
                        if ($t['value'] === $value) { $match = false; break; }
                    }
                    break;
                case TAG_OPERATOR_NOT_LIKE:
                    $match = true;
                    foreach ($matching as $t) {
                        if ($value === '' || stripos($t['value'], $value) !== false) { $match = false; break; }
                    }
                    break;
                case TAG_OPERATOR_LIKE:
                default:
                    $match = false;
                    foreach ($matching as $t) {
                        if ($value === '' || stripos($t['value'], $value) !== false) { $match = true; break; }
                    }
                    break;
            }

            $results[] = $match;
        }

        return $evaltype == TAG_EVAL_TYPE_OR ? in_array(true, $results, true) : !in_array(false, $results, true);
    }

    /**
     * Retorna as preferências salvas (ou padrões) de uma tabela para renderização sem flicker no backend.
     *
     * @param string $table                Nome/ID da tabela (ex: 'template-editor')
     * @param array  $defaultHiddenColumns Lista de IDs de colunas ocultas por padrão
     * @return array
     */
    public static function getTablePreferences(string $table, array $defaultHiddenColumns = []): array {
        $username = '';
        if (class_exists('\CWebUser', false) && !empty(\CWebUser::$data)) {
            $username = (string) (\CWebUser::$data['username'] ?? \CWebUser::$data['alias'] ?? '');
        }

        $data = \Modules\AdminTools\Actions\ModulesDb::getStore('table_preferences', []);

        $global = $data['_global'][$table] ?? [];
        $userPref = ($username !== '' && isset($data[$username][$table])) ? $data[$username][$table] : [];

        $effective = array_merge([
            'order' => [],
            'widths' => [],
            'visibility' => [],
            'alignment' => 'center',
            'fontSize' => 12,
            'showGridLines' => false,
            'tagsToShow' => 2
        ], $global, $userPref);

        $globalVis = is_array($global['visibility'] ?? null) ? $global['visibility'] : [];
        $userVis = is_array($userPref['visibility'] ?? null) ? $userPref['visibility'] : [];
        $mergedVis = array_merge($globalVis, $userVis);

        $finalVisibility = [];
        if (!empty($mergedVis)) {
            $finalVisibility = $mergedVis;
        } else {
            foreach ($defaultHiddenColumns as $col) {
                $finalVisibility[$col] = false;
            }
        }

        $effective['visibility'] = $finalVisibility;
        return $effective;
    }

    public function onBeforeAction(CController $action): void {
        // Coleta periódica (limitada por tempo) de cadastro/último login para o Controle de Usuários,
        // executada para qualquer usuário antes que o Housekeeping limpe auditoria e sessões.
        try {
            if (self::isSubmoduleEnabled('user_control')
                    && class_exists('\\Modules\\AdminToolsUserControl\\Actions\\UserControlService')) {
                \Modules\AdminToolsUserControl\Actions\UserControlService::sync();
            }
        }
        catch (\Throwable $e) {
        }

        if (!self::hasModuleAccess()) {
            if (array_key_exists($action->getAction(), $this->getActions())) {
                throw new \CAccessDeniedException();
            }
            return;
        }

        // Endpoint de I/O do terminal é chamado várias vezes por segundo e já possui CSRF nativo do CController.
        $action_name = method_exists($action, 'getAction') ? (string) $action->getAction() : (string) ($_REQUEST['action'] ?? '');
        if ($action_name === 'admintools.ssh.terminal.api') {
            return;
        }

        // Proteção CSRF centralizada para TODOS os POSTs da suíte AdminTools* (13 módulos)
        // Executada FORA do try/catch para que CAccessDeniedException interrompa a requisição imediatamente.
        $is_post = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET')) === 'POST';
        $native_csrf_actions = [
            'admintools.ssh.terminal.api',
            'admintools.hosts.delete',
            'admintools.hosts.promote',
            'admintools.discovery.run',
            'admintools.server.admin.save',
            'admintools.server.admin.ha',
            'admintools.db.wizard'
        ];
        if ($is_post && str_starts_with($action_name, 'admintools.') && !in_array($action_name, $native_csrf_actions, true)) {
            $csrf_name = defined('CSRF_TOKEN_NAME') ? CSRF_TOKEN_NAME : '_csrf_token';
            $csrf_token = (string) ($_POST[$csrf_name] ?? $_REQUEST[$csrf_name] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
            $valid_csrf = $csrf_token !== '' && class_exists('\CCsrfTokenHelper')
                && (\CCsrfTokenHelper::check($csrf_token, $action_name)
                    || \CCsrfTokenHelper::check($csrf_token, 'admin.tools.post'));
            if (!$valid_csrf) {
                $is_ajax = strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest'
                    || stripos((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json') !== false
                    || isset($_POST['ajax_save_badge_setting'])
                    || $action_name === 'admintools.table.preferences'
                    || $action_name === 'admintools.host.edit';
                if ($is_ajax) {
                    header('Content-Type: application/json; charset=UTF-8');
                    http_response_code(403);
                    echo json_encode(['error' => _('Token CSRF inválido ou ausente.')], JSON_UNESCAPED_UNICODE);
                    exit;
                }
                throw new \CAccessDeniedException();
            }
        }

        try {
            // Registra automaticamente a ordem de habilitação dos submódulos assim que são ativados/desativados
            self::syncSubmoduleEnableOrder();

            // Captura antecipada de snapshots completos de elementos em vias de exclusão para reconstrução
            \Modules\AdminTools\Actions\AuditReconstructionService::inspectAndCaptureDeletions($action);

            // Sincronização antecipada de reconhecimentos recebidos via POST antes de calcular os badges do menu
            if (!empty($_POST['acknowledge_hostids'])) {
                if ($action_name === 'admintools.discovery') {
                    \Modules\AdminTools\Actions\BadgeService::acknowledgeDiscovery((array)$_POST['acknowledge_hostids']);
                } elseif ($action_name === 'admintools.homologacao') {
                    \Modules\AdminTools\Actions\BadgeService::acknowledgeHomologacao((array)$_POST['acknowledge_hostids']);
                }
            } elseif (!empty($_POST['ack_action']) && !empty($_POST['hostids'])) {
                $hids = array_values((array)$_POST['hostids']);
                if ($action_name === 'admintools.discovery') {
                    \Modules\AdminTools\Actions\BadgeService::acknowledgeDiscovery($hids);
                } elseif ($action_name === 'admintools.homologacao') {
                    \Modules\AdminTools\Actions\BadgeService::acknowledgeHomologacao($hids);
                }
            }

            if (!empty($_POST['acknowledge_ids'])) {
                \Modules\AdminTools\Actions\BadgeService::acknowledgeApprovals((array)$_POST['acknowledge_ids']);
                \Modules\AdminTools\Actions\BadgeService::clearBadgeCache();
            }
            if (!empty($_POST['acknowledge_keys'])) {
                \Modules\AdminTools\Actions\BadgeService::acknowledgeAudit((array)$_POST['acknowledge_keys']);
                \Modules\AdminTools\Actions\BadgeService::clearBadgeCache();
            }
            if (!empty($_POST['mark_read'])) {
                $mark_ids = (array)$_POST['mark_read'];
                if ($action_name === 'admintools.notifications') {
                    $username = \Modules\AdminTools\Actions\BadgeService::currentUser();
                    \Modules\AdminTools\Actions\NotificationService::markRead($username, $mark_ids);
                    \Modules\AdminTools\Actions\BadgeService::clearBadgeCache();
                } elseif ($action_name === 'admintools.audit.list' || $action_name === 'admintools.audit.general' || $action_name === 'admintools.audit.reports') {
                    \Modules\AdminTools\Actions\BadgeService::acknowledgeAudit($mark_ids);
                    \Modules\AdminTools\Actions\BadgeService::clearBadgeCache();
                } elseif ($action_name === 'admintools.approvals' || $action_name === 'admintools.solicitations') {
                    $username = \Modules\AdminTools\Actions\BadgeService::currentUser();
                    \Modules\AdminTools\Actions\BadgeService::acknowledgeApprovals($mark_ids, $username);
                    \Modules\AdminTools\Actions\BadgeService::clearBadgeCache();
                } elseif ($action_name === 'admintools.template.trash') {
                    $username = \Modules\AdminTools\Actions\BadgeService::currentUser();
                    \Modules\AdminTools\Actions\BadgeService::acknowledgeTemplateTrash($mark_ids, $username);
                    \Modules\AdminTools\Actions\BadgeService::clearBadgeCache();
                }
            }
            if (!empty($_POST['delete_sigs'])) {
                if ($action_name === 'admintools.audit.list' || $action_name === 'admintools.audit.general' || $action_name === 'admintools.audit.reports') {
                    \Modules\AdminTools\Actions\BadgeService::hideAuditForUser((array)$_POST['delete_sigs']);
                    \Modules\AdminTools\Actions\BadgeService::clearBadgeCache();
                }
            }
            if (!empty($_POST['clean_user_audit'])) {
                \Modules\AdminTools\Actions\BadgeService::clearUserAudit();
                \Modules\AdminTools\Actions\BadgeService::clearBadgeCache();
            }
            if (!empty($_POST['delete_ids'])) {
                if ($action_name === 'admintools.notifications') {
                    $username = \Modules\AdminTools\Actions\BadgeService::currentUser();
                    \Modules\AdminTools\Actions\NotificationService::delete($username, (array)$_POST['delete_ids']);
                    \Modules\AdminTools\Actions\BadgeService::clearBadgeCache();
                }
            }
            if (!empty($_POST['approve_ids']) || !empty($_POST['approve_id']) || !empty($_POST['reject_ids']) || !empty($_POST['reject_id']) || !empty($_POST['delete_history_ids'])) {
                $appr_ids = array_filter(array_merge(
                    (array)($_POST['approve_ids'] ?? []),
                    (array)($_POST['approve_id'] ?? []),
                    (array)($_POST['reject_ids'] ?? []),
                    (array)($_POST['reject_id'] ?? []),
                    (array)($_POST['delete_history_ids'] ?? [])
                ));
                if (!empty($appr_ids)) {
                    \Modules\AdminTools\Actions\BadgeService::acknowledgeApprovals($appr_ids);
                    \Modules\AdminTools\Actions\BadgeService::clearBadgeCache();
                }
            }
            if (!empty($_POST['restore_id']) || !empty($_POST['restore_ids']) || !empty($_POST['delete_permanent_id']) || !empty($_POST['delete_permanent_ids']) || !empty($_POST['delete_ids']) || !empty($_POST['delete_id']) || !empty($_POST['empty_all_trash']) || !empty($_POST['empty_trash'])) {
                \Modules\AdminTools\Actions\BadgeService::clearBadgeCache();
            }

            if ($action_name === 'admintools.settings' && isset($_POST['save']) && empty($_POST['only_settings_order']) && empty($_POST['only_menu_order']) && isset($_POST['save_settings_full'])) {
                $config = \Modules\AdminTools\Actions\ApprovalService::loadConfig();
                $is_admin = self::isModuleAdmin();
                $adm_menus = self::getAdminMenus();
                $badge_map = [
                    'discovery'       => 'show_badge_discovery',
                    'homologacao'     => 'show_badge_homologacao',
                    'trigger_review'  => 'show_badge_trigger_review',
                    'host_editor'     => 'show_badge_host_editor',
                    'host_trash'      => 'show_badge_host_trash',
                    'template_editor' => 'show_badge_template_editor',
                    'template_trash'  => 'show_badge_template_trash',
                    'map_editor'      => 'show_badge_map_editor',
                    'audit'           => 'show_badge_audit',
                    'notifications'   => 'show_badge_notifications',
                    'solicitations'   => 'show_badge_approvals',
                ];
                foreach ($badge_map as $m_key => $c_key) {
                    if (self::isSectionAvailable($m_key) && ($is_admin || in_array($m_key, $adm_menus, true))) {
                        $config[$c_key] = isset($_POST[$c_key]);
                    }
                }
                \Modules\AdminTools\Actions\ApprovalService::saveConfig($config);
                \Modules\AdminTools\Actions\BadgeService::clearBadgeCache();
            }

            if (!APP::Component()->has('menu.main')) {
                return;
            }

            $menu = APP::Component()->get('menu.main');
            if ($menu->find('Ferramentas Administrativas') !== null
                || $menu->find('Admin Tools') !== null
                || $menu->find(_('Ferramentas Administrativas')) !== null) {
                return;
            }

            $submenu = new \CMenu();
            $submenu_items = [];
            $has_any_access = false;
            $total_badges = 0;

            if (self::checkAccess('discovery', 'read')) {
                $item = self::menuItem(self::tr('Descoberta de Hosts', 'Host Discovery'))
                    ->setAction('admintools.discovery');
                if (\Modules\AdminTools\Actions\BadgeService::isBadgeEnabled('discovery')) {
                    $cnt = \Modules\AdminTools\Actions\BadgeService::getDiscoveryCount();
                    if ($cnt > 0) {
                        $total_badges += $cnt;
                        $item->setAdminToolsBadge($cnt);
                    }
                }
                $submenu_items['discovery'] = $item;
                $has_any_access = true;
            }
            
            if (self::checkAccess('homologacao', 'read')) {
                $item = self::menuItem(self::tr('Hosts em Homologação', 'Staging Hosts'))
                    ->setAction('admintools.homologacao');
                if (\Modules\AdminTools\Actions\BadgeService::isBadgeEnabled('homologacao')) {
                    $cnt = \Modules\AdminTools\Actions\BadgeService::getHomologacaoCount();
                    if ($cnt > 0) {
                        $total_badges += $cnt;
                        $item->setAdminToolsBadge($cnt);
                    }
                }
                $submenu_items['homologacao'] = $item;
                $has_any_access = true;
            }
            
            if (self::checkAccess('trigger_review', 'read')) {
                $item = self::menuItem(self::tr('Revisão de Triggers', 'Trigger Review'))
                    ->setAction('admintools.trigger.review');
                if (\Modules\AdminTools\Actions\BadgeService::isBadgeEnabled('trigger_review')) {
                    $cnt = \Modules\AdminTools\Actions\BadgeService::getPendingCountForSection('trigger_review');
                    if ($cnt > 0) {
                        $item->setAdminToolsBadge($cnt);
                        $total_badges += $cnt;
                    }
                }
                $submenu_items['trigger_review'] = $item;
                $has_any_access = true;
            }

            $hosts_menu = new \CMenu();
            $has_hosts_submenu = false;
            $hosts_badges = 0;
            if (self::checkAccess('host_editor', 'read')) {
                $item = self::menuItem(self::tr('Editor de Hosts', 'Host Editor'))
                    ->setAction('admintools.host.editor');
                if (\Modules\AdminTools\Actions\BadgeService::isBadgeEnabled('host_editor')) {
                    $cnt = \Modules\AdminTools\Actions\BadgeService::getPendingCountForSection('host_editor');
                    if ($cnt > 0) {
                        $item->setAdminToolsBadge($cnt);
                        $total_badges += $cnt;
                        $hosts_badges += $cnt;
                    }
                }
                $hosts_menu->add($item);
                $has_hosts_submenu = true;
                $has_any_access = true;
            }

            if (self::checkAccess('host_importer', 'read')) {
                $hosts_menu->add(
                    (new \CMenuItem(self::tr('Importador de Hosts', 'Host Importer')))
                        ->setAction('admintools.host.importer')
                );
                $has_hosts_submenu = true;
                $has_any_access = true;
            }

            if (self::checkAccess('host_trash', 'read')) {
                $trash_item = self::menuItem(self::tr('Lixeira de Hosts', 'Host Trash'))
                    ->setAction('admintools.host.trash');
                if (\Modules\AdminTools\Actions\BadgeService::isBadgeEnabled('host_trash')) {
                    $trash_cnt = \Modules\AdminTools\Actions\HostTrashService::getTrashCount();
                    if ($trash_cnt > 0) {
                        $trash_item->setAdminToolsBadge($trash_cnt);
                        $total_badges += $trash_cnt;
                        $hosts_badges += $trash_cnt;
                    }
                }
                $hosts_menu->add($trash_item);
                $has_hosts_submenu = true;
                $has_any_access = true;
            }

            if ($has_hosts_submenu) {
                $hosts_parent = self::menuItem(self::tr('Hosts', 'Hosts'));
                if ($hosts_badges > 0) {
                    $hosts_parent->setAdminToolsBadge($hosts_badges);
                }
                $hosts_parent->setSubMenu($hosts_menu);
                $submenu_items['hosts'] = $hosts_parent;
            }

            $templates_menu = new \CMenu();
            $has_templates_submenu = false;
            $templates_badges = 0;

            if (self::checkAccess('template_editor', 'read')) {
                $item = self::menuItem(self::tr('Editor de Templates', 'Template Editor'))
                    ->setAction('admintools.template.editor');
                if (\Modules\AdminTools\Actions\BadgeService::isBadgeEnabled('template_editor')) {
                    $cnt = \Modules\AdminTools\Actions\BadgeService::getPendingCountForSection('template_editor');
                    if ($cnt > 0) {
                        $item->setAdminToolsBadge($cnt);
                        $total_badges += $cnt;
                        $templates_badges += $cnt;
                    }
                }
                $templates_menu->add($item);
                $has_templates_submenu = true;
                $has_any_access = true;
            }
            if (self::checkAccess('template_importer', 'read')) {
                $templates_menu->add(
                    (new \CMenuItem(self::tr('Importador de Templates', 'Template Importer')))
                        ->setAction('admintools.template.importer')
                );
                $has_templates_submenu = true;
                $has_any_access = true;
            }
            if (self::checkAccess('template_editor', 'write')) {
                $templates_menu->add(
                    (new \CMenuItem(self::tr('Classificar Templates', 'Classify Templates')))
                        ->setUrl(
                            (new \CUrl('zabbix.php'))
                                ->setArgument('action', 'admintools.template.tagger')
                                ->setArgument('active_tab', 'templates'),
                            'admintools.template.tagger'
                        )
                );
                $templates_menu->add(
                    (new \CMenuItem(self::tr('Tagging Inteligente', 'Smart Tagging')))
                        ->setAction('admintools.template.tagger')
                );
                $has_templates_submenu = true;
                $has_any_access = true;
            }

            if (self::checkAccess('template_trash', 'read')) {
                $trash_item = self::menuItem(self::tr('Lixeira de Templates', 'Template Trash'))
                    ->setAction('admintools.template.trash');
                if (\Modules\AdminTools\Actions\BadgeService::isBadgeEnabled('template_trash')) {
                    $trash_cnt = \Modules\AdminTools\Actions\TemplateTrashService::getTrashCount();
                    if ($trash_cnt > 0) {
                        $trash_item->setAdminToolsBadge($trash_cnt);
                        $total_badges += $trash_cnt;
                        $templates_badges += $trash_cnt;
                    }
                }
                $templates_menu->add($trash_item);
                $has_templates_submenu = true;
                $has_any_access = true;
            }
            
            if ($has_templates_submenu) {
                $templates_parent = self::menuItem(self::tr('Templates', 'Templates'));
                if ($templates_badges > 0) {
                    $templates_parent->setAdminToolsBadge($templates_badges);
                }
                $templates_parent->setSubMenu($templates_menu);
                $submenu_items['templates'] = $templates_parent;
            }

            $maps_menu = new \CMenu();
            $has_maps_submenu = false;
            $maps_badges = 0;

            if (self::checkAccess('map_editor', 'read')) {
                $item = self::menuItem(self::tr('Editor de Mapas', 'Map Editor'))
                    ->setAction('admintools.map.editor');
                if (\Modules\AdminTools\Actions\BadgeService::isBadgeEnabled('map_editor')) {
                    $cnt = \Modules\AdminTools\Actions\BadgeService::getPendingCountForSection('map_editor');
                    if ($cnt > 0) {
                        $item->setAdminToolsBadge($cnt);
                        $total_badges += $cnt;
                        $maps_badges += $cnt;
                    }
                }
                $maps_menu->add($item);
                $has_maps_submenu = true;
                $has_any_access = true;
            }

            if (self::checkAccess('map_importer', 'read')) {
                $maps_menu->add(
                    (new \CMenuItem(self::tr('Importador de Mapas', 'Map Importer')))
                        ->setAction('admintools.map.importer')
                );
                $has_maps_submenu = true;
                $has_any_access = true;
            }

            if ($has_maps_submenu) {
                $maps_parent = self::menuItem(self::tr('Mapas', 'Maps'));
                if ($maps_badges > 0) {
                    $maps_parent->setAdminToolsBadge($maps_badges);
                }
                $maps_parent->setSubMenu($maps_menu);
                $submenu_items['maps'] = $maps_parent;
            }

            $has_audit_submenu = false;
            $audit_menu = new \CMenu();
            $audit_badges = 0;

            if (self::checkAccess('audit', 'read')) {
                $item_auto = self::menuItem(self::tr('Auditoria de Automações', 'Automation Audit'))
                    ->setAction('admintools.audit.list');
                if (\Modules\AdminTools\Actions\BadgeService::isBadgeEnabled('audit')) {
                    $audit_cnt = \Modules\AdminTools\Actions\BadgeService::getAuditUnseenCount();
                    if ($audit_cnt > 0) {
                        $total_badges += $audit_cnt;
                        $audit_badges += $audit_cnt;
                        $item_auto->setAdminToolsBadge($audit_cnt);
                    }
                }
                $audit_menu->add($item_auto);
                $has_audit_submenu = true;
                $has_any_access = true;
            }

            if (self::checkAccess('audit_general', 'read')) {
                $item_general = self::menuItem(self::tr('Auditoria Geral', 'General Audit'))
                    ->setAction('admintools.audit.general');
                $audit_menu->add($item_general);
                $has_audit_submenu = true;
                $has_any_access = true;
            }

            if (self::checkAccess('audit_reports', 'read')
                || self::checkAccess('audit', 'read')
                || self::checkAccess('audit_general', 'read')) {
                $item_reports = self::menuItem(self::tr('Relatórios', 'Reports'))
                    ->setAction('admintools.audit.reports');
                $audit_menu->add($item_reports);
                $has_audit_submenu = true;
                $has_any_access = true;
            }

            if ($has_audit_submenu) {
                $audit_parent = self::menuItem(self::tr('Auditoria', 'Audit'));
                if ($audit_badges > 0) {
                    $audit_parent->setAdminToolsBadge($audit_badges);
                }
                $audit_parent->setSubMenu($audit_menu);

                $submenu_items['audit'] = $audit_parent;
            }

            if (self::checkAccess('notifications', 'read')) {
                $notifications_item = self::menuItem(self::tr('Central de Notificações', 'Notification Center'))
                    ->setAction('admintools.notifications');
                if (\Modules\AdminTools\Actions\BadgeService::isBadgeEnabled('notifications')) {
                    $unread_count = \Modules\AdminTools\Actions\BadgeService::getNotificationsUnreadCount();
                    if ($unread_count > 0) {
                        $total_badges += $unread_count;
                        $notifications_item->setAdminToolsBadge($unread_count);
                    }
                }
                $submenu_items['notifications'] = $notifications_item;
                $has_any_access = true;
            }

            if (self::checkAccess('solicitations', 'read')) {
                $item = self::menuItem(self::tr('Painel de Solicitações', 'Requests Panel'))
                    ->setAction('admintools.solicitations');
                if (\Modules\AdminTools\Actions\BadgeService::isBadgeEnabled('approvals') || \Modules\AdminTools\Actions\BadgeService::isBadgeEnabled('solicitations')) {
                    $cnt = \Modules\AdminTools\Actions\BadgeService::getApprovalsPendingCount();
                    if ($cnt > 0) {
                        $total_badges += $cnt;
                        $item->setAdminToolsBadge($cnt);
                    }
                }
                $submenu_items['solicitations'] = $item;
                $has_any_access = true;
            }

            // Terminal SSH exige papel de Editor ou Administrador do menu (Visualizador não basta).
            if (self::checkAccess('ssh_terminal', 'write')) {
                $submenu_items['ssh_terminal'] = self::menuItem(self::tr('Terminal SSH', 'SSH Terminal'))
                    ->setAction('admintools.ssh.terminal');
                $has_any_access = true;
            }

            if (self::checkAccess('user_control', 'read')) {
                $submenu_items['user_control'] = self::menuItem(self::tr('Controle de Usuários', 'User Control'))
                    ->setAction('admintools.user.control');
                $has_any_access = true;
            }

            if (self::checkAccess('server_admin', 'read')) {
                $submenu_items['server_admin'] = self::menuItem(self::tr('Administração do Servidor', 'Server Administration'))
                    ->setAction('admintools.server.admin');
                $has_any_access = true;
            }

            // Exibir Configurações apenas para quem pode gerenciar as regras do módulo.
            if (self::checkAccess('settings', 'full')) {
                $submenu_items['settings'] = (new \CMenuItem(self::tr('Configurações', 'Settings')))
                    ->setAction('admintools.settings');
                $has_any_access = true;
            }

            foreach (self::getUserMenuOrder() as $menu_key) {
                if (isset($submenu_items[$menu_key])) {
                    $submenu->add($submenu_items[$menu_key]);
                    unset($submenu_items[$menu_key]);
                }
            }
            foreach ($submenu_items as $item) {
                $submenu->add($item);
            }

            if (!$has_any_access) {
                return;
            }

            $admintools = self::menuItem(self::tr('Ferramentas Administrativas', 'Admin Tools'));
            $admintools->setIcon('zi-wrench-alt');
            if ($total_badges > 0) {
                $admintools->setAdminToolsBadge($total_badges, true);
            }
            $admintools->setAliases([
                'admintools.discovery',
                'admintools.trigger.review',
                'admintools.homologacao',
                'admintools.host.editor',
                'admintools.host.importer',
                'admintools.template.editor',
                'admintools.template.importer',
                'admintools.template.tagger',
                'admintools.map.editor',
                'admintools.map.importer',
                'admintools.audit.list',
                'admintools.audit.general',
                'admintools.audit.reports',
                'admintools.audit.reports.export',
                'admintools.notifications',
                'admintools.solicitations',
                'admintools.approvals',
                'admintools.ssh.terminal',
                'admintools.user.control',
                'admintools.server.admin',
                'admintools.settings'
            ]);
            $admintools->setSubMenu($submenu);

            $current_action = $_REQUEST['action'] ?? '';
            if (in_array($current_action, [
                'admintools.discovery',
                'admintools.trigger.review',
                'admintools.homologacao',
                'admintools.host.editor',
                'admintools.host.importer',
                'admintools.template.editor',
                'admintools.template.importer',
                'admintools.template.tagger',
                'admintools.map.editor',
                'admintools.map.importer',
                'admintools.audit.list',
                'admintools.audit.general',
                'admintools.audit.reports',
                'admintools.audit.reports.export',
                'admintools.notifications',
                'admintools.solicitations',
                'admintools.approvals',
                'admintools.ssh.terminal',
                'admintools.user.control',
                'admintools.server.admin',
                'admintools.settings'
            ], true)) {
                $admintools->setSelected();
                $admintools->addClass('is-expanded');
            }

            if ($menu->find(_('Monitoring')) !== null) {
                $menu->insertAfter(_('Monitoring'), $admintools);
            } elseif ($menu->find('Monitoring') !== null) {
                $menu->insertAfter('Monitoring', $admintools);
            } elseif ($menu->find(_('Dashboards')) !== null) {
                $menu->insertAfter(_('Dashboards'), $admintools);
            } elseif ($menu->find('Dashboards') !== null) {
                $menu->insertAfter('Dashboards', $admintools);
            } else {
                $menu->add($admintools);
            }
        }
        catch (\Throwable $e) {
            error_log('ADMINTOOLS MENU ERROR: '.$e->getMessage());
        }
    }

    /**
     * Retorna mensagem clara ao usuário informando a necessidade de permissão nativa no Zabbix e orientando a procurar o Administrador.
     */
    public static function getZabbixPermissionErrorMessage(string $action = 'edição', string $object = 'item', ?string $extraDetails = null): string {
        $action_lower = mb_strtolower($action, 'UTF-8');
        $msg = sprintf(
            _('Para que você consiga realizar esta %s de %s, é necessário possuir também o devido permissionamento dentro do sistema Zabbix (permissão de escrita no grupo do objeto ou tipo de usuário adequado). Por favor, procure o Administrador do Zabbix para solicitar a permissão para %s também dentro do sistema.'),
            $action_lower,
            $object,
            $action_lower
        );
        if ($extraDetails !== null && trim($extraDetails) !== '') {
            $msg .= ' ' . sprintf(_('(Detalhe retornado pelo sistema: %s)'), trim($extraDetails));
        }
        return $msg;
    }

    /**
     * Define o erro no CMessageHelper com a mensagem de orientação de permissão no Zabbix.
     */
    public static function addZabbixPermissionError(string $action = 'edição', string $object = 'item', ?string $extraDetails = null): void {
        if (class_exists('\CMessageHelper')) {
            \CMessageHelper::setErrorTitle(self::getZabbixPermissionErrorMessage($action, $object, $extraDetails));
        }
    }

    /**
     * Verifica se uma mensagem ou exceção indica falha de permissão no Zabbix.
     */
    public static function isZabbixPermissionError($error): bool {
        if ($error instanceof \Throwable) {
            $error = $error->getMessage();
        }
        $str = (string) $error;
        if ($str === '') {
            return false;
        }
        $lower = mb_strtolower($str, 'UTF-8');
        $terms = [
            'no permissions',
            'sem permissão',
            'sem permissao',
            'permissão',
            'permissao',
            'permission',
            'access denied',
            'acesso negado',
            'privilégio',
            'privilegio',
            'privilege',
            'not authorized',
            'não autorizado',
            'nao autorizado',
            'cannot update',
            'cannot delete',
            'cannot add',
            'read-only',
            'somente leitura'
        ];
        foreach ($terms as $term) {
            if (strpos($lower, $term) !== false) {
                return true;
            }
        }
        return false;
    }

    /**
     * Extrai as mensagens de erro recentes do CMessageHelper.
     */
    public static function getRecentZabbixErrorMessage(): string {
        if (!class_exists('\CMessageHelper')) {
            return '';
        }
        $messages = \CMessageHelper::getMessages();
        $parts = [];
        foreach ($messages as $m) {
            if (!empty($m['message'])) {
                $parts[] = (string) $m['message'];
            }
        }
        return implode('; ', $parts);
    }

    /**
     * Verifica se o usuário autenticado possui permissão nativa de escrita no Zabbix para um ou mais objetos.
     */
    public static function hasZabbixWriteAccess(string $type, $ids): bool {
        if (!class_exists('API', false) || !class_exists('\CWebUser', false) || empty(\CWebUser::$data)) {
            return false;
        }
        if (isset(\CWebUser::$data['type']) && (int)\CWebUser::$data['type'] === USER_TYPE_SUPER_ADMIN) {
            return true;
        }
        if (isset(\CWebUser::$data['type']) && (int)\CWebUser::$data['type'] === USER_TYPE_ZABBIX_USER) {
            return false;
        }
        $ids = array_values(array_filter((array) $ids));
        if (empty($ids)) {
            return true;
        }
        try {
            switch (strtolower($type)) {
                case 'host':
                    $res = \API::Host()->get(['hostids' => $ids, 'editable' => true, 'preservekeys' => true]);
                    return count($res) === count($ids);
                case 'template':
                    $res = \API::Template()->get(['templateids' => $ids, 'editable' => true, 'preservekeys' => true]);
                    return count($res) === count($ids);
                case 'trigger':
                    $res = \API::Trigger()->get(['triggerids' => $ids, 'editable' => true, 'preservekeys' => true]);
                    return count($res) === count($ids);
            }
        } catch (\Throwable $e) {
            return false;
        }
        return true;
    }

    /**
     * Formata qualquer erro ou exceção da API Zabbix para orientar o usuário se for erro de permissão.
     */
    public static function formatZabbixApiError($error, string $action = 'edição', string $object = 'item'): string {
        $raw = ($error instanceof \Throwable) ? $error->getMessage() : (string) $error;
        if (self::isZabbixPermissionError($raw)) {
            return self::getZabbixPermissionErrorMessage($action, $object, $raw);
        }
        return $raw !== '' ? $raw : self::getZabbixPermissionErrorMessage($action, $object);
    }
}
