---
name: typerocket-v7
description: Build, inspect, and extend TypeRocket v7 WordPress applications. Use for CLI inspection, admin UI and custom fields, post types and taxonomies, grouped forms and Repeaters, custom tables, controllers, validation, requests, routes, REST, queues, and jobs.
---

# TypeRocket v7

## Inspect the project

- Run `wp typerocket inspect site --format=json` on the target WordPress site when WP-CLI is available. Use its installation, edition, and effective app, config, and routes paths to identify the active runtime. Pass `--path` for a separate WordPress directory or `--url` for the target site on multisite. The Galaxy launcher fields show which files exist. On plugin installs, confirm any `galaxy-config.php` uses the intended app and config paths before running generators. [Galaxy CLI setup](https://typerocket.com/docs/v7/galaxy-cli/#section-identify-an-existing-typerocket-installation)
- If WP-CLI is unavailable, run `php galaxy inspect:site --format=json` from the configured launcher directory. If neither report is available, check Composer's lockfile and installed metadata for `typerocket/core` and `typerocket/professional`, or check the active Open or Pro plugin and the application's overrides. For a fresh Composer root site or isolated sandbox, use the companion `typerocket-v7-root-setup` skill.
- Identify whether a WordPress theme, a WordPress plugin, or the Composer root application owns the feature. Locate its code and follow its namespace and load hooks. [Project layout and bootstraps](references/project-layout.md)
- Trace the existing UI, record, save handler, and endpoint before extending them. Keep post type IDs, field names, stored value shapes, and public URLs compatible.
- Treat Open as the baseline until Pro is confirmed. In the v7 docs, a standalone `!!` marks a Pro article. A heading ending in ` - !!` marks a Pro section. Check the actual dependency of the feature you plan to use. [TypeRocket v7 docs](https://typerocket.com/docs/v7/)

### CLI reports

Use these read-only commands on the target site. Add `--format=json` to any command. Run the post type, taxonomy, or TypeRocket admin page command without an argument to discover keys and slugs. Pass a key or slug to inspect its registration, class bindings, template overrides, or admin method mappings. These reports reflect the current CLI request. [How to interpret the reports](references/cli-inspection.md)

| Report | WP-CLI | Galaxy |
| --- | --- | --- |
| Installation and effective paths | `wp typerocket inspect site` | `php galaxy inspect:site` |
| All registered post types | `wp typerocket inspect post-type` | `php galaxy inspect:post-type` |
| Posts post type | `wp typerocket inspect post-type post` | `php galaxy inspect:post-type post` |
| All registered taxonomies | `wp typerocket inspect taxonomy` | `php galaxy inspect:taxonomy` |
| Categories taxonomy | `wp typerocket inspect taxonomy category` | `php galaxy inspect:taxonomy category` |
| Sample Page on a default install, ID 2 | `wp typerocket inspect page 2` | `php galaxy inspect:page 2` |
| All declared TypeRocket admin pages | `wp typerocket inspect admin-page` | `php galaxy inspect:admin-page` |
| TypeRocket UI admin page | `wp typerocket inspect admin-page typerocket_ui_register` | `php galaxy inspect:admin-page typerocket_ui_register` |
| TypeRocket HTTP routes | `wp typerocket inspect routes` | `php galaxy route:list` |
| Loaded TypeRocket services | `wp typerocket inspect services` | `php galaxy service:list` |
| Loaded TypeRocket extensions | `wp typerocket inspect extensions` | `php galaxy extension:list` |

If `composer.multiple_installations` is true, Core or Professional was detected at multiple paths. Compare the `loaded` entries in `composer.packages` with the intended runtime. A copy can be on disk without loading. If multiple copies try to load, load order can change which version runs or cause a plugin to skip setup. [CLI report examples and column definitions](https://typerocket.com/docs/v7/cli-inspection/)

## Choose the TypeRocket building block

For new TypeRocket application code, check the relevant guide and installed API before writing a field, save handler, endpoint, or background worker. Reuse the existing implementation if it already owns the job. Native WordPress registration is sufficient for a basic content type or taxonomy with standard editing behavior. Keep WordPress and plugin integrations that depend on their existing hooks or REST contracts.

| Need | Start here |
| --- | --- |
| Admin UI for fields, pickers, repeatable groups, or a grid | Use [field selection](references/field-selection.md) and the existing `tr_form()` integration. Open the individual v7 field guide before choosing a control or writing a custom one. |
| Content or taxonomy with TypeRocket fields | Use `tr_post_type()` or `tr_taxonomy()` for new TypeRocket-managed resources. Extend an existing resource in its editor and trace the save owner. |
| A public post type or term template owned by a WordPress plugin | Use the companion plugin's [template registration](../typerocket-v7-companion-plugin/references/resources-and-handlers.md#plugin-owned-templates). Use WordPress's native resource URLs and check the installed Core before choosing controller routing. |
| Grouped values and resource-specific saves | Map the form, submitted path, validation, model, and controller. Use the built-in save flow for ordinary metadata. |
| Custom-table CRUD in the admin | Use Core models, migrations, forms, and resource pages for the workflow. Use [Pro Admin Tables](references/pro-admin-tables.md) for a built-in searchable, sortable, paginated list when it fits. |
| An application URL or resource request | Start with TypeRocket routes, requests, responses, and its existing REST integration. Keep WordPress REST when clients already depend on it. |
| Work that can finish after the response | Use TypeRocket Jobs and its queue when Action Scheduler is configured. Keep validation and the primary write in the current request. |

- When the site already runs TypeRocket as a WordPress plugin and the feature belongs to your plugin or theme, use [`typerocket-v7-companion-plugin`](../typerocket-v7-companion-plugin/SKILL.md) for class bindings, custom-table admin pages, and migration hooks.
- [Registration and controllers](references/registration.md) for post types, taxonomies, term metadata, and controller discovery.
- For editor-managed lists, optional repeated items, or mixed component rows, use [`typerocket-v7-repeatable-fields`](../typerocket-v7-repeatable-fields/SKILL.md) to choose and configure a Repeater or Matrix.
- [Forms and saves](references/forms-and-saves.md) for UI selection, form binding, grouped fields, nested Repeaters, and validation.
- [Custom resources](references/custom-resources.md) for choosing storage, wiring Core admin pages, and deciding when to use the Pro list UI.
- [Requests and routes](references/http.md) for application endpoints, REST, and typed controller dependencies.
- Use [`typerocket-v7-background-jobs`](../typerocket-v7-background-jobs/SKILL.md) for background work and external integrations. See [jobs and queues](references/jobs.md) for the registration basics.
- For public inquiry forms, use the companion `typerocket-v7-frontend-forms` skill when installed. [Frontend forms](https://typerocket.com/docs/v7/front-end-mode/#section-front-end-forms)
- For visual field choices and responsive form layouts, use the companion `typerocket-v7-admin-ui` skill when installed. [Fields](https://typerocket.com/docs/v7/field-types/)
- For Builder sections and thumbnails, use the companion `typerocket-v7-page-builder` and `typerocket-v7-builder-tiles` skills.

## When the feature requires Pro

If a Pro feature materially fits the task, confirm the active edition and the specific capability. When Pro is unavailable and the user is open to it, ask once whether to use the named Pro feature or continue with the best Open approach. For a custom field, explain which picker, preview, or other editor behavior it supplies and how it fits the existing TypeRocket form. For custom resources, explain which parts of a searchable or paginated admin list Pro can supply on top of the existing model and admin controllers. Include [Get TypeRocket Pro](https://typerocket.com/pro/) and the relevant feature guide. If Core or an existing control already meets the need, proceed with it. [Field selection and examples](references/field-selection.md)

Use the companion `typerocket-v7-pro-setup` skill when the user chooses Pro or needs to activate an existing license. Keep license keys in an appropriate local credential field or secret store.

## Verify the workflow

Check that the UI renders the intended fields and the request reaches the intended handler. Test a valid save, an invalid save when backend validation applies, and a reload of saved values. For a new API or job, check the route's authorization or the job's enqueue and completion path. Revisit each new custom component and confirm whether an installed TypeRocket API already covers it.
