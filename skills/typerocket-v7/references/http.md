# Use TypeRocket requests and routes

Choose the entry point that owns the interaction.

- **Existing WordPress editor.** Add fields to the form and use its save path. Opening a second form or building a separate endpoint changes how WordPress and other plugins participate in the save.
- **Application URL.** Use `tr_route()` and map the specific HTTP method and path to a TypeRocket controller. Use the application's `routes/public.php` or the `typerocket_routes` hook from its plugin or theme. Confirm routing is enabled. Name a route if forms or links will reference it and use `toRoute()` for the form action.
- **Browser working with a TypeRocket resource.** Check its existing TypeRocket REST registration and use `tr_form(...)->useRest()` when it should submit there. The resource ID and HTTP method select the action. If a post type or taxonomy was registered outside TypeRocket, the REST guide shows its explicit registry mapping. Check the existing controller before adding a second entry point.
- **Public inquiry or contact form.** Use the companion `typerocket-v7-frontend-forms` skill when installed for the storage decision, validation, honeypot, and cache exclusions. [Frontend forms](https://typerocket.com/docs/v7/front-end-mode/#section-front-end-forms)
- **WordPress REST or rewrite contract.** Keep WordPress REST routes for existing clients or integrations that expect them. `setRest()` on a post type or taxonomy enables WordPress REST exposure. TypeRocket REST is a separate resource API. WordPress rewrites remain useful when an existing content URL only needs to map to WordPress query variables.

[Routes](https://typerocket.com/docs/v7/routes/) · [Routes from plugins and themes](https://typerocket.com/docs/v7/routes/#section-routes-for-plugins-themes) · [TypeRocket REST API](https://typerocket.com/docs/v7/rest-api/)

## Read and respond through the controller

Follow the project's typed `TypeRocket\Http\Request` and `TypeRocket\Http\Response` conventions. Use `getFields()` for the TypeRocket form payload, including dot paths for grouped fields. For a custom form prefix, read it with `getFormPrefix()` and pass it to `getFields()`. Use the request helpers for query parameters, JSON, and uploads as appropriate.

Use the installed middleware stack for shared checks, a policy or capability check for record access, and the resource's existing validation before writing. A nonce provides request verification and still needs the relevant authorization check. Use the TypeRocket response for status, redirects, errors, headers, or JSON on a TypeRocket route. Check accepted methods, success responses, invalid data, and unauthorized access.

[Requests](https://typerocket.com/docs/v7/requests/) · [Responses](https://typerocket.com/docs/v7/responses/) · [Middleware](https://typerocket.com/docs/v7/middleware/) · [Policies](https://typerocket.com/docs/v7/policies/)
