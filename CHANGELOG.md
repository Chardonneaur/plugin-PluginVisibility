# Changelog

## 1.0.0 - 2026-02-10

- Initial release
- Multi-select system setting to choose which plugins to hide from non-Super Users
- Filters reports, widgets, subcategories, admin menus, and top menus
- Blocks API and controller access to hidden plugins with standard permission errors
- Fail-closed design: if settings cannot be loaded, non-core plugins are blocked
- 25 core/infrastructure plugins protected from being hidden
