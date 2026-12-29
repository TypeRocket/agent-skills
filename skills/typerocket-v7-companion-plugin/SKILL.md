---
name: typerocket-v7-companion-plugin
description: Extend an existing TypeRocket v7 WordPress plugin install from an independently shipped plugin or theme. Use for namespaced post types, taxonomies, public single and archive templates, model and controller handlers, admin forms and validation, custom routes, custom-table admin pages, or activation and upgrade migrations when the host app folder and configuration belong to the site.
---

# Extend an installed TypeRocket site

Use the active TypeRocket v7 runtime. Your plugin or theme owns its bootstrap, Composer PSR-4 namespace, models, controllers, views, and schema. Leave the site's app namespace, override folders, TypeRocket package, and existing configuration in place. Build the baseline with Open APIs. On sites that already have Pro, use available Pro features when they fit the request and preserve the existing implementation. Check the edition before making Pro a dependency.

Start with `wp typerocket inspect site --format=json` to confirm the host runtime, edition, and override paths. Use the resource and component reports to find registrations and loaded services before deciding where to integrate. WP-CLI can run these reports on a plugin install with no separate Galaxy launcher once the installed Core provides the commands. [CLI inspection workflow](../typerocket-v7/references/cli-inspection.md)

## Pick the integration points

| Task | Start here |
| --- | --- |
| Load your PHP classes | Require your own `vendor/autoload.php` from the plugin file or theme bootstrap. Use Composer for your classes and dependencies. The host plugin loads TypeRocket. |
| Register resources or admin UI | Attach a callback to `typerocket_loaded` directly from the bootstrap. TypeRocket attaches its registration hooks after this action. |
| Add named classes for a post type or taxonomy | Bind the resource with `setModelClass(ModelClass::class)` and `setHandler(ControllerClass::class)`. Give the controller the same explicit `$modelClass`. |
| Add fields inside the existing post or term form | Use `tr_meta_box()->apply($postType)` or the taxonomy's `setMainForm()`, then render fields from `tr_form()`. |
| Validate TypeRocket fields in the native editor | Use `onValidateSave()` on a `WPPostController` or `WPTermController` subclass, with TypeRocket's `Validator` and the actual submitted field paths. |
| Render a single post, post type archive, or term from a plugin | Set absolute paths with `setTemplates()`. Check empty archives on the installed Open build. If the host has the Core template router enabled, bind explicit calls to your plugin's controller. |
| Add an application URL | Register on `typerocket_routes` with an explicit `[ControllerClass::class, 'method']`. Keep normal WordPress post, term, and archive URLs when they fill the need. |
| Add custom-table admin pages | Use Core `Model`, `tr_page()` with explicit handlers and method maps, `tr_form()`, and your own views. See [Pro Admin Tables](../typerocket-v7/references/pro-admin-tables.md) when the site needs a built-in searchable list. |
| Apply schema changes | Use Core `Migrate` with your own directory and tracking option. Run migration checks from activation and from the installed code when it next loads in the admin after an update. |

## Use the right reference

- Read [Resources, forms, and handlers](references/resources-and-handlers.md) when registering content or taxonomies, validating grouped fields, or adding routes. Use the [plugin-owned templates](references/resources-and-handlers.md#plugin-owned-templates) section for plugin-rendered singles, archives, and terms.
- Read [Custom tables and lifecycle](references/tables-and-lifecycle.md) when you need schema changes, admin pages, activation, or ZIP replacement behavior.
- Use the [tested Reading Room companion plugin](references/reading-room.md) for a complete Open example. Its [source](assets/reading-room/) can be adapted to the feature's actual namespace, IDs, fields, and table.

## Verify the complete path

Test with the active TypeRocket v7 plugin and the companion code as separate installations. Run an Open-only check when the feature must support Open. Exercise the real WordPress admin form, a valid submission, an invalid submission, and a fresh reload of stored data. Verify capability and nonce enforcement for independent admin writes. For native editors, check WordPress fields and TypeRocket metadata separately.

For plugin-owned templates, use a signed-out browser. Check the empty and populated archive, a single post, and the term view. Check unrelated queries, scheduled and password-protected content, and a classic-theme switch. If you support both file and controller selection, verify the router takes precedence when enabled and the file still works when it is disabled.

When adding a migration, test activation on an empty test database, then upload a second plugin release over the active first release. Check the new schema and history, confirm existing rows survived, and reload to ensure the migration is skipped once applied. Test deactivation and reactivation when the feature owns persistent data.
