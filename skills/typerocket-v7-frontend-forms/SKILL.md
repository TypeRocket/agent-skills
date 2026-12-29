---
name: typerocket-v7-frontend-forms
description: Build public-facing TypeRocket v7 forms for inquiries, contact, bookings, and other visitor submissions using application routes, backend validation, spam protection, cache exclusions, and an agreed storage model.
---

# TypeRocket v7 frontend forms

Use this for a site visitor submitting a form on the public site. Find the existing page, route, controller, storage, and middleware before creating new ones. Keep an existing integration when it already meets the requested contract.

## Decide where submissions go

If the project or request has no storage decision, ask how staff should receive and work with submissions before building persistence. Offer the existing workflow, a private custom post type, or a custom table. Confirm delivery-only behavior if the user wants email or a CRM without a local inbox.

- A **private post type** fits an inbox that should use the normal WordPress list and edit workflow. Use the project’s TypeRocket post type and model conventions, keep the type out of public queries and public REST, and restrict inbox access to the relevant role. Store extra fields as post metadata as appropriate. This uses the existing WordPress schema.
- A **custom table** fits an independent workflow, structured filtering, or dedicated indexes and retention. Use a TypeRocket base model and a Galaxy migration owned by the app or plugin. Generate it with the project’s `php galaxy make:migration create_inquiries_table` entry point. Match column lengths and indexes to validation and expected queries, use `{!!prefix!!}` for a WordPress-prefixed table, and test `php galaxy migrate up` against an isolated database. Include the migration in the deployment. Handle an existing inbox and its historical data explicitly if moving storage. Core supports the model, migration, and staff pages. Use [custom resource guidance](../typerocket-v7/references/custom-resources.md) if staff need a searchable, sortable, or paginated inbox and you are deciding whether Pro’s built-in list is a better fit.

[Models](https://typerocket.com/docs/v7/models/) · [Galaxy migrations](https://typerocket.com/docs/v7/migrations/)

## Wire the public submission

1. Use a named `tr_route()->post()` in the application's public routes or `typerocket_routes` hook. Bind a public form with `tr_form([])->toRoute($name, [], 'POST')`; use the form's open and close methods for the request fields. A theme can keep its own field markup and CSS while submitting to the same TypeRocket route. When using TypeRocket's frontend assets, enable them on the relevant page with `tr_frontend_enable()` if the project does not already load them.
2. Use the controller's `TypeRocket\Http\Request` and `Response`. Read the form body with `getFields()` for the default `tr` group, or the explicitly configured prefix. Allowlist fields and check expected types before normalizing, applying rules, or saving. Keep server-owned IDs, statuses, recipients, and ownership outside the visitor's writable data.
3. Use `tr_validator($rules, $fields)->validate(true)` for a small flow or a typed `TypeRocket\Http\Fields` class when following the app's existing convention. HTML constraints help visitors and PHP rules decide what can be saved. For an inquiry the rules might be:

   ```php
   $rules = [
       'name' => 'required|max:100',
       'email' => 'required|email|max:254',
       'message' => 'required|min:10|max:3000',
   ];
   ```

4. On failure, map validator errors to the labelled fields, preserve only safe values for redisplay, and use a 422 response or the app’s private redirect/error flow. On success, save or deliver once through the agreed path, then use a redirect to a known confirmation page for a plain browser POST. Keep personally identifying data out of URLs and public responses. For editing an existing private record, check the resource's authorization separately.

[Routes](https://typerocket.com/docs/v7/routes/) · [Frontend mode](https://typerocket.com/docs/v7/front-end-mode/) · [Validator](https://typerocket.com/docs/v7/validator/) · [HTTP Fields](https://typerocket.com/docs/v7/http-fields/) · [Responses](https://typerocket.com/docs/v7/responses/)

For formatted messages and attachments, follow [Submission content and uploads](references/submission-content.md) for editor settings, an HTML allowlist, safe admin output, and private file handling.

## Account for spam prevention and caches

- Preserve the expected request-verification middleware on the POST and verify it actually runs on the chosen route. A WordPress nonce is a request check. The default guest nonce is shared across logged-out visitors, so choose a session-bound strategy if a guest operation needs stronger CSRF protection. Treat spam prevention, authorization, and request verification as separate requirements.
- Use `$form->honeypot()` or `tr_honeypot_fields()` with TypeRocket’s `CheckSpamHoneypot` middleware. Keep trap fields outside normal tab order and accessible editing. Check the installed middleware response before wiring UI feedback. In v7.0.1 the default handler ends a tripped request with HTTP 200 before the controller writes. Verify zero writes or notifications when the trap is tripped.
- A plain honeypot only needs consistent field names and empty values. Expiring nonces, timed or session-bound spam tokens, errors, and old input need a fresh response. Exclude the form page or load a fresh form fragment from an uncached endpoint. Keep the POST endpoint, private error responses, and token endpoints out of shared caches. TypeRocket’s response `disablePageCache()` helps after PHP runs. Also configure any upstream cache or static-file rule that can serve a response before PHP.
- For TypeRocket Pro Rapid Pages, v7.0.1 exposes `rapid.ignore.paths` in `config/rapid.php` and the `typerocket_ext_rapid_pages_ignore` filter. Patterns match the path with surrounding slashes removed. Check the site's host, CDN and cache config for equivalent exclusions, purge previously cached form pages, and verify POST reaches the controller. Keep cache exclusions separate from nonce exceptions.

[Form honeypot](https://typerocket.com/docs/v7/honeypot/) · [Rapid Pages](https://typerocket.com/docs/v7/extension-rapid-pages/) · [WordPress nonces](https://developer.wordpress.org/apis/security/nonces/)

## Verify as a signed-out visitor

Test a valid submission, invalid and omitted fields, a missing or expired token, and a filled honeypot. Verify that failures leave storage and delivery unchanged. Test fresh and warmed caches with two separate guest sessions, including an invalid submission with old input. Check that refreshing confirmation does not resubmit the form and that staff can retrieve a saved inquiry using the intended workflow.
