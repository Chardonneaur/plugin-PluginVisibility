# Plugin Visibility

## Description

Control which plugins are visible to non-Super User accounts in Matomo. Super Users can select specific plugins to hide — their menus, reports, widgets, and API endpoints will become invisible and inaccessible to all other users.

This is useful when your Matomo instance has premium or internal plugins installed that should only be available to administrators, while regular users should see a simplified interface.

### Features

- **Hide menus** — Admin and top menu items from hidden plugins are removed
- **Hide reports** — Reporting menu entries and report data from hidden plugins are filtered out
- **Hide widgets** — Dashboard widgets from hidden plugins are not shown
- **Block API access** — API calls to hidden plugins return a standard permission error
- **Block page access** — Direct URL access to hidden plugin pages is denied
- **Simple configuration** — Multi-select setting in the General Settings admin page
- **Fail-closed design** — If settings cannot be loaded, non-core plugins are blocked rather than exposed

### How it works

1. A Super User navigates to **Administration > General Settings > PluginVisibility**
2. Selects one or more plugins from the multi-select list
3. Saves the settings

From that point on, any user without Super User access will not see or be able to access the hidden plugins. Super Users always retain full access to everything.

Core plugins that are essential for Matomo to function (CoreHome, Login, Dashboard, UsersManager, etc.) are excluded from the list and cannot be hidden.
