# Build a custom admin resource

Use a post type or taxonomy when records should follow WordPress's content or term lifecycle. Use metadata for values that belong to one of those records. A custom table fits data with its own schema, query needs, or separate lifecycle.

## Model and storage

Use the existing TypeRocket base model or generate one with the project's Galaxy setup. Match its table, connection and primary key to the application. Use its model relationships where applicable. Add a TypeRocket migration when you need to change the schema. Use the project's table prefix or the migration placeholder `{!!prefix!!}`. Test a new migration against a development database.

[Models](https://typerocket.com/docs/v7/models/) · [Model relationships](https://typerocket.com/docs/v7/relationships/) · [Migrations](https://typerocket.com/docs/v7/migrations/)

## Admin workflow

- For one screen, use the existing WordPress menu callback or `tr_page()` and a handler. A base model and custom table can be used in Open.
- For related screens using the Pro table UI, follow the **Pro Custom Resources** recipe. Use a resource name distinct from the site's post types and taxonomies. `tr_resource_pages()` registers a full set of resource screens, including show and delete. If the task only calls for index, add, and edit, register those three with `tr_page()` and use Pro's `tr_table()` for the model-backed index and search. If Pro is absent and the user wants that workflow, offer the companion setup skill.
- Resolve view names against the project's configured views directory. In a fresh Composer root project, `tr_view('warehouse-locations.form')` resolves to `resources/views/warehouse-locations/form.php`. Add and edit can share that file. Keep the form's `create` and `update` actions aligned with the `POST` and `PUT` admin page mappings.
- Bind `tr_form()` to the resource's model and action. Match the controller's validation and maximum lengths to the schema. Apply permissions to menu visibility and to the request action that reads or writes records. Verify create, edit, and reload through the WordPress admin, and test that unauthorized requests and invalid inputs cannot write.
- Check the existing admin route or TypeRocket REST mapping before registering another endpoint. Keep the public URLs and save paths the project already uses.

[Admin pages](https://typerocket.com/docs/v7/admin-pages/) · [Policies](https://typerocket.com/docs/v7/policies/) · [Custom Resources (Pro)](https://typerocket.com/docs/v7/custom-resources/) · [Table UI (Pro)](https://typerocket.com/docs/v7/tables/)
