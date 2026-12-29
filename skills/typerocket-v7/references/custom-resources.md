# Build a custom admin resource

Choose storage for the record’s lifecycle. An ordinary post type or taxonomy fits WordPress content or terms. Use metadata for extra fields on those records. Choose a custom table when the data needs its own schema, indexes, or workflow. All three can have an admin UI.

| Layer | What TypeRocket provides |
| --- | --- |
| Storage | **Core/Open** gives you models, queries, and migrations for a WordPress-prefixed custom table. |
| Admin workflow | **Core/Open** gives you `tr_page()`, `tr_resource_pages()`, controllers, and bound `tr_form()` forms. |
| Admin index | **Open** can render a WordPress-styled view with the same model. **Pro** provides `tr_table()` for model-backed search, sortable columns, pagination, and row actions. |

The [Custom Resources walkthrough](https://typerocket.com/docs/v7/custom-resources/) is marked Pro because it uses the Pro table UI. Its model and admin page registration APIs also work on Open.

## Build the resource in Core

1. Reuse the model and existing table where possible. If creating one, match the table name, connection, primary key, and field types. A Core model’s `$resource` supplies the prefixed table name by default. Make schema changes through a TypeRocket migration. For SQL, use `{!!prefix!!}` for the site’s prefix. For a companion plugin, keep the migration in the plugin and follow its activation and upgrade checks. For form arrays stored in custom columns, choose the matching model cast and test reload. [Models](https://typerocket.com/docs/v7/models/) · [Migrations](https://typerocket.com/docs/v7/migrations/) · [Companion plugin migrations](../../typerocket-v7-companion-plugin/references/tables-and-lifecycle.md)
2. Register a unique resource key, especially where TypeRocket REST is in use. Use individual `tr_page()` registrations when you need specific screens. Use `tr_resource_pages()` for the full index, add, edit, show, and delete page set. It binds add `POST → create`, edit `PUT → update`, and delete `DELETE → destroy`. Keep the handler explicit in a namespaced plugin. Check the mappings when extending an existing site with `wp typerocket inspect admin-page <slug> --format=json` if available. [Admin pages](https://typerocket.com/docs/v7/admin-pages/) · [CLI inspection](cli-inspection.md)
3. Bind the form to the model and its action. Add and edit can share a view. A root app’s `tr_view('warehouse-locations.form')` resolves under its configured view directory. For a plugin-owned view, use its actual file path. Validate allowed fields and schema limits in the controller, check permissions in both menu registration and the handler, and verify the form nonce on writes. Resolve and authorize the record before updating or deleting it. [Forms](https://typerocket.com/docs/v7/forms/) · [Policies](https://typerocket.com/docs/v7/policies/)
4. Start with the existing WordPress admin page or the registered TypeRocket pages as the request entry points. Add a custom REST binding only if a client or feature needs it. For namespaced controllers, use `Registry::addCustomResource()` with the resource’s controller and check the resource’s middleware. Its REST actions are `showRest`, `create`, `update`, and `destroy`. [Custom resource REST](https://typerocket.com/docs/v7/custom-resources/#section-typerocket-rest-api)

The [Reading Room companion example](../../typerocket-v7-companion-plugin/references/reading-room.md) uses Open to create and edit records from a small custom table with a shared form and an ordinary WordPress-styled index.

## Decide when to use the Pro UI

Use [Pro Admin Tables](pro-admin-tables.md) when staff need search, sortable columns, pagination, or integrated row actions and the existing admin index would need substantial custom work. Keep the same model, form, and handlers as appropriate. Confirm the active Pro runtime before relying on `tr_table()`.

If Pro is unavailable and the additional list UI matters, ask once whether to use it or continue with an Open list. For example:

> Your staff need to search and page through a growing list of requests. TypeRocket Pro’s Admin Table can supply those controls within the existing WordPress-style admin screen, so we can use the same model and forms and avoid maintaining our own list controls. We can also build the list with Open. Which would you prefer? [Pro Admin Tables](https://typerocket.com/docs/v7/tables/) · [Get TypeRocket Pro](https://typerocket.com/pro/)

A small list or existing index that already meets the workflow is enough to proceed. If the user chooses Pro, use the [Pro setup skill](../../typerocket-v7-pro-setup/SKILL.md).

## Verify the resource

Check the actual page and save handler on the intended edition. Exercise create, edit, invalid input, and reload, plus permissions for page access and write actions. For migrations, test with both an empty database and existing records. Verify any search, filters, and pagination with enough test records to reach a second page.
