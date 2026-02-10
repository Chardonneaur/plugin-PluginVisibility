<?php

namespace Piwik\Plugins\PluginVisibility;

use Piwik\Plugin\Manager as PluginManager;
use Piwik\Settings\FieldConfig;
use Piwik\Settings\Plugin\SystemSettings as BaseSystemSettings;
use Piwik\Settings\Plugin\SystemSetting;

class SystemSettings extends BaseSystemSettings
{
    /** @var SystemSetting */
    public $hiddenPlugins;

    /**
     * Plugins that must never be hidden — the 18 always-activated core plugins
     * plus other infrastructure plugins whose absence would break the UI.
     */
    public const SKIP_PLUGINS = [
        // Always-activated core plugins (Plugin\Manager::$pluginToAlwaysActivate)
        'CoreVue',
        'CoreHome',
        'CoreUpdater',
        'CoreAdminHome',
        'CoreConsole',
        'CorePluginsAdmin',
        'CoreVisualizations',
        'Installation',
        'SitesManager',
        'UsersManager',
        'Intl',
        'API',
        'Proxy',
        'LanguagesManager',
        'WebsiteMeasurable',
        'Morpheus',
        'BulkTracking',
        'FeatureFlags',
        // Infrastructure plugins — hiding these would break login, logging, or navigation
        'Login',
        'TwoFactorAuth',
        'Monolog',
        'Diagnostics',
        'Dashboard',
        'Widgetize',
        // This plugin itself
        'PluginVisibility',
    ];

    protected function init()
    {
        $this->hiddenPlugins = $this->createHiddenPluginsSetting();
    }

    private function createHiddenPluginsSetting(): SystemSetting
    {
        return $this->makeSetting(
            'hiddenPlugins',
            [],
            FieldConfig::TYPE_ARRAY,
            function (FieldConfig $field) {
                $field->title = 'Plugins hidden from non-Super Users';
                $field->description = 'Select plugins whose menus, reports, and widgets should be hidden from users who do not have Super User access.';
                $field->uiControl = FieldConfig::UI_CONTROL_MULTI_SELECT;
                $field->availableValues = self::getAvailablePluginNames();

                $field->validate = function ($value) {
                    if (!is_array($value)) {
                        throw new \Exception('Value must be an array.');
                    }
                    $allowed = self::getAvailablePluginNames();
                    foreach ($value as $pluginName) {
                        if (!is_string($pluginName) || !array_key_exists($pluginName, $allowed)) {
                            throw new \Exception('Invalid plugin name: ' . strip_tags((string) $pluginName));
                        }
                    }
                };
            }
        );
    }

    /**
     * Returns an associative array of plugin names that may be hidden.
     * Excludes core/essential plugins that must never be hidden.
     */
    public static function getAvailablePluginNames(): array
    {
        $plugins = PluginManager::getInstance()->getPluginsLoadedAndActivated();
        $names = [];

        foreach ($plugins as $plugin) {
            $pluginName = $plugin->getPluginName();
            if (!in_array($pluginName, self::SKIP_PLUGINS, true)) {
                $names[$pluginName] = $pluginName;
            }
        }

        ksort($names);
        return $names;
    }
}
