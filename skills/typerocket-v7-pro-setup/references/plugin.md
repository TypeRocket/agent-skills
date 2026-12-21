# Install and activate the Pro plugin ZIP

1. Confirm the WordPress install and site's version. Locate any TypeRocket application overrides and note which installer is active. If the site is on v6, follow the upgrade guide to preserve the project files and copied Galaxy launcher.
2. Retrieve the **TypeRocket Pro v7 – Sculptor** ZIP from the customer's purchase receipt or download area if their signed-in TypeRocket account is available and they have authorized the download. Otherwise ask for the local path to the downloaded ZIP. Keep the licensed archive private.
3. On the target site, upload the ZIP from **Plugins → Add New Plugin → Upload Plugin** and activate it. In a shell with WP-CLI, install from the supplied local path.

```sh
wp --path=/path/to/wordpress plugin install /path/to/typerocket-pro-v7.zip --activate
```

4. Open **Settings → TypeRocket** when you can access the target WordPress admin, so the user can enter and activate the license there. They can retrieve it from **Purchases → View Licenses** in their TypeRocket account. When older versions are installed, verify which version is loaded. The v7 upgrade guide describes how Sculptor takes over from v6 while both versions are present on a compatible site.
5. Confirm WordPress loads v7 Pro, the settings page shows the expected license status when activation is needed, and the application can use the requested Pro feature. If a custom form subclass hides the Pro fields, follow the documented Pro override steps and merge changes into the existing subclass and config.

[TypeRocket account](https://typerocket.com/account/) · [Pro plugin install](https://typerocket.com/docs/v7/install-via-plugin/#section-pro-plugin-installation) · [Upgrade guide](https://typerocket.com/docs/v7/upgrade-guide-v6-to-v7/) · [WP-CLI plugin install](https://developer.wordpress.org/cli/commands/plugin/install/)
