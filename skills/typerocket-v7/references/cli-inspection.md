# Inspect the active WordPress site

Use the read-only CLI reports before modifying registrations, routing, services, or extensions on an existing TypeRocket site. Prefer `--format=json` when parsing a report. Use the table for a person reviewing the site. Both CLIs report what loaded in the current request.

## Find the runtime and launcher

1. Run `wp typerocket inspect site --format=json` against the intended WordPress directory. Pass `--path` if your working directory differs, and `--url` to select a multisite site. If WordPress runs in a container, use its PHP and the paths inside that container.
2. When WP-CLI is unavailable, use `php galaxy inspect:site --format=json` beside the configured launcher. On a plugin install, compare `galaxy_site_launcher` and `galaxy_runtime_launcher` with the site's launcher configuration. The presence of a file alone tells you where it exists. The report's effective paths tell you what the running application uses.
3. Check `installation`, `edition`, `runtime_path`, `app_path`, `app_autoload_path`, `config_path`, and `routes_path`. Use `overrides.folders` to find any theme or project override actually in effect. Check `pretty_permalinks` and `permalink_structure` when the task changes public URLs.
4. If `composer.multiple_installations` is true, read `composer.warning`. Compare the package paths and `loaded` values in `composer.packages`. A detected copy may belong to an inactive plugin. If multiple copies try to load, load order can cause a plugin to skip setup or mix versions. Follow the loaded copy's path when checking the active API.
5. If the commands are missing, confirm the WordPress target and installed Core build. If the site uses an older build without reports, read the site's existing bootstrap, override settings, and Composer metadata or plugin version. Use the site's existing CLI setup when it has one. [Galaxy setup and examples](https://typerocket.com/docs/v7/galaxy-cli/)

## Trace a feature before editing

| Task | Read from the report |
| --- | --- |
| Extend a post type or taxonomy | List the resources first if you only know the display label. In the detail, use `registration.registered_by` and `typerocket.registration` to distinguish TypeRocket registrations, extensions to existing resources, and bindings supplied to native registrations. Use the exact registered key in application code. |
| Find the model or controller | Read `typerocket.model` and `typerocket.controller`. Check `resolved`, `file`, and `line` before relying on the binding. Follow the binding to the owning application source. |
| Diagnose a template | Compare `template_overrides.files`, `routing_mode`, `configured_handlers`, and `registered_routes` on the detailed resource report. A registered route is evidence from the CLI bootstrap. Check the actual WordPress request to confirm which template wins. For an ordinary page, its `assigned_template` is the stored assignment. |
| Trace a TypeRocket admin request | Find the menu slug with the admin-page overview. In the detail, use `method_mappings.methods` and `method_mappings.default` to identify the action or callable. For a custom resource, follow its handler to the list view and confirm the model used there, especially if it is passed explicitly to Pro’s `tr_table()`. |
| Trace an application route | Read the route's `methods`, `match`, `handler`, and any `name`. Verify the request URL and method in the environment that serves it. |
| Check a custom field | Start with the site report’s `edition`, loaded package versions, and effective config path. Then follow `app.class.form` and the actual field definition in the target editor. The site report identifies the runtime. A form override or an editor-specific registration may change which fields are usable. [Field selection](field-selection.md) |
| Confirm a dependency loaded | Read the service or extension list before relying on a host feature. Follow its `class` and `file`. Services also report their container `alias`. Inspect the site's configuration and the `typerocket_services` or `typerocket_extensions` filter if a configured feature is absent. |

For a report that is missing an expected resource, check whether the relevant hook runs in a normal CLI request. Confirm conditional admin or front-end registrations in the environment where they run. Use the inspection commands before and after the change to verify the registration, then test the actual save, route, or template that the user asked about.

[Command examples](../SKILL.md#cli-reports) · [CLI report tables and column definitions](https://typerocket.com/docs/v7/cli-inspection/)
