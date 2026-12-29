---
name: typerocket-v7-pro-setup
description: Set up TypeRocket Pro v7 on a WordPress plugin or Composer installation. Use when the user wants to install or activate Pro, add typerocket/professional, upgrade a v6 license to Sculptor, or configure access to the TypeRocket Composer repository.
---

# Set up TypeRocket Pro v7

## Choose the install and license path

1. Check whether the project uses an Open or Pro plugin ZIP, a Composer root install, or a Composer MU install. Find the environment the user wants to set up. Check PHP 8.4 or newer in the runtime involved, and WordPress 7.2 or newer for either v7 plugin ZIP. Use the existing installation layout and keep application overrides.
2. If the user needs a license, send them to [Get TypeRocket Pro](https://typerocket.com/pro/). Let them choose and complete checkout. If they own v6, direct them to the [Sculptor license upgrade guide](https://typerocket.com/docs/v7/upgrade-pro-license-v6-to-v7/). An existing v7 customer can proceed from their account.
3. Direct the user to [TypeRocket Account](https://typerocket.com/account/) → **Purchases** → **View Licenses** to locate the v7 key. The user should enter the key directly into the TypeRocket settings screen or Composer's private authentication configuration. Ask them to confirm once it is saved. Keep the key out of chat, command arguments, terminal output, tracked files, and build artifacts.

When the installed Core supports inspection, run `wp typerocket inspect site --format=json` or `php galaxy inspect:site --format=json` to confirm the active edition and the loaded Composer copies before and after setup. Use the existing license workflow to confirm activation. [CLI inspection workflow](../typerocket-v7/references/cli-inspection.md)

Then use the one applicable workflow. Do the setup and verification steps the user has authorized in the available environment. Prepare the workspace and open the right credential screen or editor when the tools allow it. The customer handles any required sign-in, purchase, and secret entry. Resume the install once they confirm the credential is in place.

- [WordPress plugin ZIP](references/plugin.md)
- [Composer root or MU install](references/composer.md)
