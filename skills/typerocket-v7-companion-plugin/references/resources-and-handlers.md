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

## Custom routes

Attach the route callback directly to `typerocket_routes` from the bootstrap so it runs when the route collection is ready. Use an explicit controller class and method. `setHandler()` is for the registered resource and does not register a public URL. Use a read-only GET for a feed or similar derived view. Routing must be enabled for this hook, and the host must send pretty URLs through WordPress. Keep native archives available when useful. To match a file-like URL such as `reading-room/catalog.json`, escape the dot in the route pattern. [Routes](https://typerocket.com/docs/v7/routes/) · [Startup hooks](https://typerocket.com/docs/v7/wordpress-hooks/)
