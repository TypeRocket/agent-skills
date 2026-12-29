# Bind, validate, and save forms

## Choose the UI first

Check the current form and [field selection guide](field-selection.md) before creating custom HTML or JavaScript. Read the individual v7 field page for the method, options, and submitted value. Reuse the project’s control for an existing workflow when it meets the need. If an unavailable Pro field would substantially simplify the editor or replace a custom control, explain that benefit and ask which path the user wants before adding the dependency or starting the custom substitute.

[Field types and submitted values](https://typerocket.com/docs/v7/field-types/) · [Tabs](https://typerocket.com/docs/v7/tabs/) · [Forms](https://typerocket.com/docs/v7/forms/)

## Choose the form context

- In a TypeRocket meta box or registered term form, start with `tr_form()` so it can resolve the current record. Render the fields inside the existing WordPress form. The TypeRocket wrapper supplies the hook nonce. An integration using its own wrapper must account for the actual submission and nonce.
- For a standalone form, bind it to the intended resource, action, and record. Use the existing controller or save handler and the form's own open and close methods. Confirm where submission data goes before choosing the validation layer.

[Fields inside existing forms](https://typerocket.com/docs/v7/forms/#section-getting-started-working-inside-existing-html-forms) · [Automatic resource binding](https://typerocket.com/docs/v7/forms/#section-data-resource-auto-resource)

## Use Repeaters for lists of fields

Use a Repeater when each item has the same fields and the editor can choose the order or how many items to add. Examples include a hero's one or two buttons (label and URL), social links (network and URL), and speakers (name, photo, and slides). An upper limit such as `setLimit(2)` keeps the editor within the design. Two button styles can follow row order, or use a style field per row when the style should move with the item. Keep individual settings such as a section anchor as single fields. [Repeaters](https://typerocket.com/docs/v7/field-repeater/)

Use native tabs in each row when editors need separate areas for primary and secondary settings. Build the tabs from the same form, and pass the tabs object directly to `setFields()` or into a fieldset within it. Use the `typerocket-v7-admin-ui` skill for layout guidance when installed. [Tabbed buttons in a Repeater](https://typerocket.com/docs/v7/tabs/#section-tab-for-repeaters-tabbed-buttons)

## Preserve grouped and nested data

A group defines the input path and the shape saved by the model. Set the form group before creating fields, then check whether the field has a group of its own. A Repeater inserts generated row keys at each nested level. Trace the rendered field name through the request, the actual fields array received by the save handler, the stored value, and the next render. Build validator paths relative to the array being validated, which may already start inside a group.

For example, in `settings.groups.?.entries.?.prices`, each path `?` walks the row keys at one Repeater level. An optional rule such as `?data_grid` allows a missing grid. Test both an empty Repeater and an existing row whose optional field is absent.

Use the application's controller or model rule for backend validation. When using `typerocket_model_provision_fields`, scope the callback to the right model and resource, return other submissions unchanged, and return the supplied or normalized fields on success. Preserve group and row keys when writing changes.

[Grouped Repeater walkthrough](https://typerocket.com/docs/v7/forms/#section-example-save-a-grouped-nested-repeater) · [Grouped validation](https://typerocket.com/docs/v7/validator/#section-validate-grouped-fields) · [Model fields filter](https://typerocket.com/docs/v7/wordpress-hooks/#section-filters-typerocketmodelprovisionfields)

For a grouped term contact, `tr_form()->setGroup('publisher_contact')` before creating the `Email` field produces `tr[publisher_contact][email]`. The model receives `publisher_contact.email` under the submitted fields array. Use `?email` if the contact email is optional. Verify the term reloads the group as a single metadata value, and decide whether invalid input should also prevent the native term write. [Term forms](https://typerocket.com/docs/v7/taxonomies/#section-forms-and-fields)

## Data Grid

Use `data_grid` when the save must enforce validity on the server. Match the validation and normalization modes to the field, including the `data` variant when its first row contains data. Normalize the passed values before persisting them when using the explicit rule. The starter's `fields.data_grid.validate_on_save` option applies to marked TypeRocket model submissions and falls back to `false` when absent.

A grid can import CSV into its existing database-backed value. Choose file-backed persistence only when the task calls for a private CSV on disk. It requires a registered context and a save integration for the owning resource.

[Data Grid validation](https://typerocket.com/docs/v7/data-grid/#section-validate-on-save) · [CSV import](https://typerocket.com/docs/v7/data-grid/#section-import-csv-into-a-database-backed-grid) · [Private CSV storage](https://typerocket.com/docs/v7/data-grid/#section-store-a-grid-as-a-private-csv)
