# Resources, forms, and handlers

## Bootstrap outside the site's application

Add a unique PSR-4 namespace in the companion plugin or theme's Composer file. Load its generated autoloader before attaching callbacks. For a theme, register the callbacks from `functions.php` or a file it includes. Avoid depending on the configured `App` namespace or assuming where the TypeRocket plugin is installed. Keep content types in a plugin when their ownership should survive a theme switch.

Prefer `typerocket_loaded` for new resources. At that point TypeRocket has loaded its services and can collect registrations before WordPress `init`. For a resource the site already manages, first trace its registry entry, handler, field names, and save path. Adding a meta box need not replace someone else's controller or re-register their post type.

## Wire both sides of the resource

For a TypeRocket-managed post type, extend `WPPost` and set `POST_TYPE` to the actual WordPress ID. For a taxonomy, extend `WPTerm` and set `TAXONOMY` to its actual ID. Use stable, unique IDs and attach the taxonomy to the registered post type. Then connect three things:

1. `setModelClass()` binds the model used when `tr_form()` resolves the editor's current record.
2. `setHandler()` binds the controller the WordPress-hook responder calls.
3. The controller's `protected $modelClass` tells its inherited persistence method which model to use.

Extend `WPPostController` or `WPTermController` for native editor saves. Preserve the inherited save method and permissions unless the feature needs a different write path. The native term add form also reaches `update()` for TypeRocket metadata, since WordPress has already created the term.

## Fields and validation

Render only fields inside native editors. The TypeRocket meta box and taxonomy form wrappers supply the hook nonce. Set the group before creating fields, for example `tr_form()->setGroup('rr_book_details')`. A field named `author_name` submits as `tr[rr_book_details][author_name]` and is read by the controller as `rr_book_details.author_name`. With a Repeater, inspect the actual row keys in the request and build validation paths relative to that structure.

Use `onValidateSave()` and `TypeRocket\Utility\Validator` for custom server-side rules. Validate expected scalar or array shapes before passing values into string rules. On failure call `respondWithErrors()` and return `false` so the base controller stops the TypeRocket metadata write. WordPress has already saved the native post or term fields by the time this runs. A requirement to reject that earlier save calls for validation at the appropriate WordPress entry point.

For standalone TypeRocket admin CRUD, use `validate(true)->redirectWithErrorsIfFailed()` in the write action if the form should reload with errors and its submitted values. Keep the allowed write payload explicit. Sanitize plain-text values and escape text, attributes, and URLs where rendered. [TypeRocket validator](https://typerocket.com/docs/v7/validator/) · [Controllers](https://typerocket.com/docs/v7/controllers/)

## Plugin-owned templates

Keep WordPress's native post type and term URLs for public content. Register the resource on `typerocket_loaded` with its slug, supported features, and archive argument. Use files in the companion plugin for the templates. Put small entry files under `templates/` and keep the queries, access checks, and view data in a controller in your own namespace.

In the main plugin file, these mappings connect a TypeRocket post type and its taxonomy to files in the companion plugin. Use the `archive` key for term pages. The `__DIR__` in this example is the companion plugin root.

```php
$postType->setTemplates([
    'single' => __DIR__ . '/templates/single-staff.php',
    'archive' => __DIR__ . '/templates/archive-staff.php',
]);

$taxonomy->setTemplates([
    'archive' => __DIR__ . '/templates/department.php',
]);
```

Check the installed Core with an empty archive before using the post type `archive` mapping. Some Open builds try to find a post before selecting that template. When targeting those builds, remove the post type `archive` line and install this scoped filter from the same registration callback. The example uses `Staff::POST_TYPE` for the plugin's real post type ID. Keep priority `0` so the host's template router can take precedence.

```php
add_filter('archive_template', static function ($template) {
    return is_post_type_archive(Staff::POST_TYPE)
        ? __DIR__ . '/templates/archive-staff.php'
        : $template;
}, 0);
```

Have each entry file call the relevant controller and render its returned View once. Use an absolute path with `tr_view($path, $data)->setEngine(\TypeRocket\Template\TemplateEngine::class)` for a plain PHP view in the companion plugin. On a classic theme, call `get_header()` and `get_footer()` in that view. For a block theme, use and test the theme's block-template integration to retain its Site Editor template parts. [WordPress template hierarchy](https://developer.wordpress.org/themes/templates/template-hierarchy/) · [TypeRocket views](https://typerocket.com/docs/v7/views/)

When a site's installed Core exposes `setTemplateRoutes()` and `setTemplateRoute()` and its `TemplateRouter` service is enabled, bind the existing controller actions explicitly on `typerocket_loaded`. Explicit class bindings keep resolution within the plugin's namespace. Matching controller routes take precedence over the file mappings. The file mappings remain available for installations without the service.

```php
$postType->setTemplateRoutes(
    [StaffDirectoryController::class, 'single'],
    [StaffDirectoryController::class, 'archive'],
);
$taxonomy->setTemplateRoute([StaffDirectoryController::class, 'department']);
```

Use the post or term already resolved by WordPress in each controller. Keep scheduled and draft items out of public lists and respect post passwords in custom views. Apply explicit post type and status constraints when a term is shared across resources. After activation and deactivation, schedule a rewrite refresh for the routes your plugin adds or removes.

## Custom routes

Attach the route callback directly to `typerocket_routes` from the bootstrap so it runs when the route collection is ready. Use an explicit controller class and method. `setHandler()` is for the registered resource and does not register a public URL. Use a read-only GET for a feed or similar derived view. Routing must be enabled for this hook, and the host must send pretty URLs through WordPress. Keep native archives available when useful. To match a file-like URL such as `reading-room/catalog.json`, escape the dot in the route pattern. [Routes](https://typerocket.com/docs/v7/routes/) · [Startup hooks](https://typerocket.com/docs/v7/wordpress-hooks/)
