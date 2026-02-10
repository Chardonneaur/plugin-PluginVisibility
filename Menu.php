<?php

namespace Piwik\Plugins\PluginVisibility;

use Piwik\Container\StaticContainer;
use Piwik\Menu\MenuAdmin;
use Piwik\Menu\MenuTop;

class Menu extends \Piwik\Plugin\Menu
{
    public function configureAdminMenu(MenuAdmin $menu)
    {
        $this->removeHiddenEntries($menu);
    }

    public function configureTopMenu(MenuTop $menu)
    {
        $this->removeHiddenEntries($menu);
    }

    /**
     * Removes menu entries whose URL module belongs to a hidden plugin.
     * Uses Reflection to directly filter the menuEntries array before the menu is built.
     * This works because PluginVisibility is loaded last in the plugin list.
     */
    private function removeHiddenEntries($menu)
    {
        $plugin = StaticContainer::get('Piwik\Plugins\PluginVisibility\PluginVisibility');
        $hidden = $plugin->getHiddenPlugins();
        if (empty($hidden)) {
            return;
        }

        $reflection = new \ReflectionClass($menu);
        $property = $reflection->getProperty('menuEntries');
        $property->setAccessible(true);
        $entries = $property->getValue($menu);

        $filtered = [];
        foreach ($entries as $entry) {
            $url = $entry[2] ?? [];
            if (is_array($url) && isset($url['module']) && in_array($url['module'], $hidden, true)) {
                continue;
            }
            $filtered[] = $entry;
        }

        $property->setValue($menu, $filtered);
    }
}
