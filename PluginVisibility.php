<?php

namespace Piwik\Plugins\PluginVisibility;

use Piwik\Container\StaticContainer;
use Piwik\Log\LoggerInterface;
use Piwik\NoAccessException;
use Piwik\Piwik;
use Piwik\Widget\WidgetsList;

class PluginVisibility extends \Piwik\Plugin
{
    private $hiddenPluginsCache = null;
    private $blockAll = false;

    public function registerEvents()
    {
        return [
            'Widget.filterWidgets'       => 'filterWidgets',
            'Report.filterReports'       => 'filterReports',
            'Category.addSubcategories'  => 'filterSubcategories',
            'API.Request.dispatch'       => 'onApiRequestDispatch',
            'Request.dispatch'           => 'onRequestDispatch',
        ];
    }

    /**
     * Returns true when settings could not be loaded AND the plugin list could not
     * be resolved either. In this state every non-core module/API must be blocked.
     */
    public function shouldBlockAll(): bool
    {
        if ($this->hiddenPluginsCache === null) {
            $this->getHiddenPlugins();
        }
        return $this->blockAll;
    }

    /**
     * Returns the list of plugin names that should be hidden from the current user.
     * Fails closed: if settings cannot be read, all non-core plugins are treated as hidden.
     * If the plugin list cannot be resolved either, $blockAll is set so that the dispatch
     * hooks can deny every non-core request.
     */
    public function getHiddenPlugins(): array
    {
        if ($this->hiddenPluginsCache !== null) {
            return $this->hiddenPluginsCache;
        }

        if (Piwik::hasUserSuperUserAccess()) {
            $this->hiddenPluginsCache = [];
            return [];
        }

        try {
            $settings = new SystemSettings();
            $value = $settings->hiddenPlugins->getValue();
            $this->hiddenPluginsCache = is_array($value) ? $value : [];
        } catch (\Exception $e) {
            $logger = StaticContainer::get(LoggerInterface::class);
            $logger->error('PluginVisibility: failed to load settings, failing closed: {exception}', [
                'exception' => $e,
            ]);

            try {
                $this->hiddenPluginsCache = array_keys(SystemSettings::getAvailablePluginNames());
            } catch (\Exception $e2) {
                $logger->error('PluginVisibility: failed to resolve plugin list, blocking all non-core modules: {exception}', [
                    'exception' => $e2,
                ]);
                $this->hiddenPluginsCache = [];
                $this->blockAll = true;
            }
        }

        return $this->hiddenPluginsCache;
    }

    /**
     * Returns true if the given module name should be blocked for the current user.
     */
    private function isBlocked(string $moduleName): bool
    {
        $hidden = $this->getHiddenPlugins();

        if (!empty($hidden) && in_array($moduleName, $hidden, true)) {
            return true;
        }

        if ($this->blockAll && !in_array($moduleName, SystemSettings::SKIP_PLUGINS, true)) {
            return true;
        }

        return false;
    }

    public function filterWidgets(WidgetsList $list)
    {
        $this->getHiddenPlugins();
        if (empty($this->hiddenPluginsCache) && !$this->blockAll) {
            return;
        }

        $toRemove = [];
        foreach ($list->getWidgetConfigs() as $widget) {
            if ($this->isBlocked($widget->getModule())) {
                $toRemove[] = [$widget->getCategoryId(), $widget->getName()];
            }
        }

        foreach ($toRemove as [$categoryId, $name]) {
            $list->remove($categoryId, $name);
        }
    }

    public function filterReports(&$reports)
    {
        $this->getHiddenPlugins();
        if (empty($this->hiddenPluginsCache) && !$this->blockAll) {
            return;
        }

        foreach ($reports as $index => $report) {
            if ($this->isBlocked($report->getModule())) {
                unset($reports[$index]);
            }
        }
    }

    public function filterSubcategories(&$subcategories)
    {
        $this->getHiddenPlugins();
        if (empty($this->hiddenPluginsCache) && !$this->blockAll) {
            return;
        }

        foreach ($subcategories as $index => $subcategory) {
            $className = get_class($subcategory);
            $parts = explode('\\', $className);
            if (isset($parts[2]) && $this->isBlocked($parts[2])) {
                unset($subcategories[$index]);
            }
        }
    }

    public function onApiRequestDispatch(&$finalParameters, $pluginName, $methodName)
    {
        if ($this->isBlocked($pluginName)) {
            throw new NoAccessException(Piwik::translate('General_ExceptionPrivilege', ['view']));
        }
    }

    public function onRequestDispatch(&$module, &$action, &$parameters)
    {
        if ($this->isBlocked($module)) {
            throw new NoAccessException(Piwik::translate('General_ExceptionPrivilege', ['view']));
        }
    }
}
