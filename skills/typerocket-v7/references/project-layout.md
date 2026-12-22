# Place TypeRocket code in the right project

Identify the active TypeRocket v7 installation and edition, then find who owns the feature. A theme or plugin can extend a site that loads TypeRocket through the Open or Pro plugin, Composer MU integration, or a Composer root install.

| Application code lives in | Where to work | How to connect it |
| --- | --- | --- |
| WordPress theme | Use `functions.php` or a bootstrap it includes for registration. Keep rendering in the theme’s views or templates and follow its asset build. | Attach registration to `typerocket_loaded`. When routing is enabled, use `typerocket_routes`. Load custom classes through the theme’s existing autoloader. |
| WordPress plugin | Use the main plugin file or its bootstrap. Keep classes, views, and migrations in the plugin. | Attach registration to `typerocket_loaded` and routes to `typerocket_routes` when routing is enabled. Use the plugin’s namespace or autoloader. A project already using the Pro-generated plugin scaffold can follow its `init()` and `routes()` lifecycle. |
| Composer root starter | Work beside `composer.json` and `galaxy`. The standard starter uses `app/` for classes, `config/` for settings, `resources/views/` for views, and `routes/public.php` for application routes. | Register through the application’s existing bootstrap and follow its configured namespace and paths. Serve `wordpress/` and run the project’s Galaxy commands from the application root. |

Put content registration and save workflows in a plugin when they need to survive a theme switch. Keep application edits out of `vendor/` and the distributed TypeRocket plugin. On an existing site without TypeRocket, choose an official plugin or Composer MU installation. Use the `typerocket-v7-root-setup` skill or the root install guide for a new Composer root site.

[Plugin installation](https://typerocket.com/docs/v7/install-via-plugin/) · [Composer installation](https://typerocket.com/docs/v7/install-via-composer/) · [Pro plugin scaffold](https://typerocket.com/docs/v7/plugins-making/)

## Extend an existing post editor

For an existing `book` post type, put this registration in an application bootstrap that loads before `typerocket_loaded`. Use the same callback in a theme or plugin. In a root project, use whichever of its existing bootstraps owns the edit.

```php
add_action('typerocket_loaded', static function () {
    tr_meta_box('Book Details')->addPostType('book')->setCallback(static function () {
        echo tr_form()->text('Subtitle');
    });
});
```

The meta box renders inside the WordPress post form. Trace the save before adding a custom handler. Test that the value survives a save and reload and that the existing post type registration continues to work.

[TypeRocket startup hooks](https://typerocket.com/docs/v7/wordpress-hooks/#section-actions-typerocketloaded) · [Routes for plugins and themes](https://typerocket.com/docs/v7/routes/#section-routes-for-plugins-themes) · [Meta boxes](https://typerocket.com/docs/v7/meta-boxes/)
