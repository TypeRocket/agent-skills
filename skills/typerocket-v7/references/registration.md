# Register content and connect its editor

## New TypeRocket-managed content

1. Find the existing registration entry point. From a plugin or theme bootstrap that loads before TypeRocket's action, `typerocket_loaded` is the normal hook for registering post types, taxonomies, and meta boxes.
2. Use `tr_post_type()` or `tr_taxonomy()` and keep the returned object. Apply a meta box or taxonomy to the post type with `apply()`, and use a taxonomy's `setMainForm()` to render a callback in its existing add and edit forms.
3. Add a resource-specific controller or model when the application needs resource-specific validation, policies, data access, or save behavior. Follow the application's existing namespace and model conventions. For explicit mappings, see `setHandler()` and `setModelClass()`.

[Startup hook](https://typerocket.com/docs/v7/wordpress-hooks/#section-actions-typerocketloaded) · [Post types](https://typerocket.com/docs/v7/post-types/) · [Taxonomies](https://typerocket.com/docs/v7/taxonomies/)

## Existing content

Attach the meta box to the existing post type ID with `addPostType()`, and render the fields in its callback. A native WordPress registration can remain in place for a field-only change. Check for existing metadata handlers and choose one owner for each field's save.

If the request needs a dedicated TypeRocket controller for an existing post type, check how and when it was registered. The documented override for a non-built-in post type runs on `init` after its owner registers it. If the project already has an integration that maps the resource or selects its controller, extend that integration. Check that an override preserves the original REST settings, rewrite rules, supports, and capabilities.

[Meta boxes](https://typerocket.com/docs/v7/meta-boxes/) · [Modify a post type](https://typerocket.com/docs/v7/post-types/#section-modify-post-type)

## Work with taxonomy terms

Use a taxonomy for classification. Use a term field when the value describes the term itself, such as an address on a Publisher. When rendering a term field, use the term form context and keep post-to-term assignments in the normal taxonomy controls. The built-in term save flow can handle ordinary term metadata on the Core edition.

For a taxonomy that needs its own validation or persistence behavior, use a `WPTermController` and term model or integrate with the project's existing handlers. `setHandler()` and `setModelClass()` let a TypeRocket taxonomy map those classes explicitly. On a verified term save, the responder calls `update()` with the term ID and falls back to `WPTermController` when the registered controller does not resolve. Test both adding and editing a term, and check that its fields and relationships reload.

On the native WordPress term screens, WordPress inserts or updates the term before the TypeRocket term responder saves metadata. Controller validation can reject the metadata and leave the term write in place. If invalid grouped fields must prevent the entire operation, validate before the native write as well. Scope that check to the taxonomy, the verified form, and its add or edit action. Test the AJAX add form separately from the edit form.

[Taxonomy forms and fields](https://typerocket.com/docs/v7/taxonomies/#section-forms-and-fields) · [Term controller](https://typerocket.com/docs/v7/controllers/#section-term-controller)

## Trace the save

For a nonce-verified TypeRocket post-editor submission, Core's post responder resolves the post type and looks it up in the TypeRocket registry. It uses the configured handler or looks for the controller matching the registered singular name in the application namespace. It then runs `update()`, with `WPPostController` as the fallback when no controller class resolves. A custom controller must use the intended model on that path. The form's model binding and the controller's model selection both matter.

If uncertain, inspect `src/Http/Responders/Hook.php`, `src/Http/Responders/PostsResponder.php`, and `src/Register/PostType.php` in the installed Core package. Verify an editor submission reaches the intended controller before adding unrelated hooks.

[Post controller](https://typerocket.com/docs/v7/controllers/#section-post-controller) · [Set handler](https://typerocket.com/docs/v7/post-types/#section-set-handler-controller) · [Set model class](https://typerocket.com/docs/v7/post-types/#section-set-model-class)
