---
name: typerocket-v7-root-setup
description: Start and verify a new TypeRocket v7 Composer root project for WordPress. Use for a fresh root installation, a disposable local skill-test site, or diagnosing a new starter's WordPress bootstrap or database connection.
---

# Set up a TypeRocket v7 Composer root project

Use the Composer root install for a new site or an isolated test site. For an existing WordPress site, check the plugin or Composer MU installation workflow. If an existing TypeRocket root project needs an update, follow its upgrade guide and keep its WordPress files and database. [v7 Composer install](https://typerocket.com/docs/v7/install-via-composer/) · [v6 to v7 upgrade](https://typerocket.com/docs/v7/upgrade-guide-v6-to-v7/)

## Create the project and connect WordPress

1. Check that Composer and Galaxy run under PHP 8.4 or newer, including when the terminal's default PHP differs from the web runtime. Check the v7 requirements and start with an empty target directory and a database for this site. For a sandbox, use isolated local storage and credentials. [v7 requirements](https://typerocket.com/docs/v7/requirements/)
2. Create the starter using the v7 constraint. Run Galaxy's root installer from the new application directory, using the database details for that environment.

```sh
composer create-project --prefer-dist typerocket/typerocket my-site '^7.0'
cd my-site
php galaxy root:install database_name database_user database_password
```

   The database values in the example are placeholders. For real credentials, follow the project's private configuration process. The installer downloads WordPress under `wordpress/` and creates `wp-config.php` at the application root with an `init.php` bootstrap. Check that both `wordpress/wp-load.php` and the root config are present. If MySQL uses a container hostname, nondefault socket, or forwarded port, set `DB_HOST` in the generated config before finishing WordPress setup.
3. Serve the `wordpress/` directory, finish the WordPress installer, and sign in. For local testing you can run the starter's PHP router on loopback.

```sh
php -S 127.0.0.1:8888 -t wordpress server.php
```

4. Check WordPress admin access and confirm the installed Composer package versions. A fresh starter installs `typerocket/core`. When the site needs Pro, use the companion `typerocket-v7-pro-setup` skill to install the package, publish the extension, and verify access to the Pro feature.

After WordPress boots, run `php galaxy inspect:site --format=json` from the application root. Check the site URL, edition, and effective paths before running generators or migrations. The WP-CLI equivalent from the root is `wp --path=wordpress typerocket inspect site --format=json`. [CLI inspection workflow](../typerocket-v7/references/cli-inspection.md)

## Add application code

Use the existing application-owned theme or plugin integration. In a clean root sandbox, a small MU plugin under `wordpress/wp-content/mu-plugins/` can register features on `typerocket_loaded`. Keep models and controllers in the starter's configured application namespace under `app/`. Verify the intended database and WordPress bootstrap before running migrations or testing a write. [Startup hook](https://typerocket.com/docs/v7/wordpress-hooks/#section-actions-typerocketloaded)
