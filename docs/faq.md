# FAQ

## Can regular Admin users configure which plugins are hidden?

No. Only Super Users can view and modify the PluginVisibility settings. This is enforced by Matomo's system settings framework, which requires Super User access and password confirmation to save changes.

## Will hidden plugins still track data?

Yes. Hiding a plugin only affects the UI and API access for non-Super Users. Tracking continues to function normally because the tracking process runs independently of user permissions.

## Will archived reports still be generated for hidden plugins?

Yes. The archiving process runs with Super User privileges, so it is unaffected by the visibility settings. Report data continues to be archived as usual.

## What happens if I hide a plugin that a user has on their dashboard?

The widget will simply not render on their dashboard. They will not see an error — the widget is silently removed from view. When the plugin is unhidden, the widget will reappear.

## What happens if a user tries to access a hidden plugin via URL?

They will see a standard Matomo permission error ("You can't access this resource as it requires a view access"). The error is identical to what Matomo shows when a user lacks permissions, so it does not reveal that the plugin is intentionally hidden.

## Can I hide the PluginVisibility plugin itself?

No. PluginVisibility is excluded from the selection list to prevent accidentally locking yourself out.

## Why can't I hide CoreHome, Dashboard, Login, and other core plugins?

These plugins are essential for Matomo to function. Hiding them would break the UI for non-Super Users. The plugin excludes all 18 always-activated core plugins plus key infrastructure plugins (Login, TwoFactorAuth, Dashboard, etc.) from the selection list.

## What happens if the database is temporarily unavailable?

The plugin follows a fail-closed design. If the settings cannot be loaded from the database, all non-core plugins are hidden from non-Super Users until the database is restored. This ensures that a database failure cannot be used to bypass the visibility controls. All errors are logged.

## Does this plugin affect the Matomo mobile app or HTTP API integrations?

Yes. API calls to hidden plugins are blocked for non-Super Users, regardless of whether the call comes from the web interface, the mobile app, or a third-party integration. To allow an integration to access a hidden plugin's API, the integration must authenticate as a Super User.

## Is this plugin compatible with Matomo for WordPress?

The plugin is designed for Matomo On-Premise (self-hosted). Compatibility with Matomo for WordPress has not been tested.
