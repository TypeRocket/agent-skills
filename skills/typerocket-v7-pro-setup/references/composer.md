# Add TypeRocket Pro with Composer

Work in the existing TypeRocket application's directory with `composer.json`, including for an MU install. Verify that the user's v7 license has Composer access. Use the Pro plugin ZIP on a regular plugin install. For a new Composer root project, use `typerocket-v7-root-setup` or the starter install guide first. Confirm WordPress can boot before publishing the Pro extension.

## Set up repository access

Add the repository if the project does not already have an equivalent entry. Restrict it to the Professional package.

```sh
composer config repositories.professional '{"type":"composer","url":"https://satis.typerocket.com","only":["typerocket/professional"]}'
```

On the machine or deployment job that runs Composer, use that environment's existing private credential store. For a private per-project setup, verify that `auth.json` is ignored and outside the web root, then have the user open it:

```sh
EDITOR=nano composer config --editor --auth
```

For an account-wide Composer auth file outside the web root, add `--global`. Ask the user to populate the `http-basic` entry for `satis.typerocket.com` in their editor. Preserve other hosts in the file. The username is the site hostname, such as `www.example.com`, and the password is the v7 Pro license key from **Account → Purchases → View Licenses**. Show the user this entry with placeholders and let them enter the key privately.

```json
{
  "http-basic": {
    "satis.typerocket.com": {
      "username": "www.example.com",
      "password": "YOUR_TYPEROCKET_PRO_V7_LICENSE_KEY"
    }
  }
}
```

In CI, have the user configure the same credentials in the secret store and inject them into the Composer step as `COMPOSER_AUTH`. Keep per-site credentials scoped to the right project or job when multiple sites share a deploy user. A website's `.env` only affects Composer if the deployment script exports the variable to that process.

[TypeRocket account](https://typerocket.com/account/) · [TypeRocket Composer authorization](https://typerocket.com/docs/v7/install-via-composer/#section-pro-repository) · [Composer authentication](https://getcomposer.org/doc/articles/authentication-for-private-packages.md)

## Install and verify

Once the user confirms the credentials are ready, use the application's supported PHP version to add the v7 package. If Pro is already present, use the locked package or the v7 upgrade guide as appropriate.

```sh
composer require 'typerocket/professional:^7.0'
php galaxy extension:publish typerocket/professional
```

The publish step can add application files and update its form subclass, so review the configured destinations and resulting changes. Preserve existing overrides. Check Composer's installed version and lockfile, then boot the application and exercise the requested Pro feature. A directory under `vendor/` can be left over from another install. Use installed Composer metadata and a runtime feature check to confirm Pro is loaded. To verify a real download, use `composer --no-cache install --prefer-dist --no-interaction` in a fresh sandbox or release directory with the lockfile and the deploy environment's auth. If the download is blocked, check the authorization host, site hostname, and whether the v7 license has an available activation. Work with the existing license configuration and keep the key out of diagnostics.

[v7 Composer install](https://typerocket.com/docs/v7/install-via-composer/) · [v6 to v7 upgrade](https://typerocket.com/docs/v7/upgrade-guide-v6-to-v7/)
