---
name: typerocket-v7-page-builder
description: Build or update TypeRocket v7 Page Builder components and reusable page sections. Use for component registration, tabbed editor fields, separate PHP views, conditional CSS classes, builder thumbnails, and Page Builder Plus integrations.
---

# Build a TypeRocket page section

## Fit the project

- Check the running TypeRocket version, edition, and application configuration. Confirm the Page Builder extension or Builder field used by the target editor. Core supplies `TypeRocket\Template\Component`, the Builder field, and the Page Builder extension. Pro's `TypeRocket\Pro\Template\AdvancedComponent` adds naming and cloning. Page Builder Plus is a separate Pro extension for reusable Blocks and revisions.
- Inspect a nearby section for its component namespace, registered key, form fields, view directory, frontend styles, and tile conventions. Preserve registered keys and saved field names on existing sections. A Builder stores each instance under its row key and component key, so moving a field into a different saved group requires a data compatibility plan.
- When a section needs a choice among named color schemes, put the Pro `swatches()` field in its **Design** tab if the active form supports it. For Open, use the same palette keys with a labelled select or visual radios. If the visual picker matters and Pro is unavailable, follow [field selection](../typerocket-v7/references/field-selection.md) to offer the Pro option. [Color schemes example](references/component.md#add-a-color-scheme-field)
- Choose a named section with a clear purpose. A feature section might have a headline, copy, image, and calls to action. Use the controls that section needs and follow the site's shared buttons, typography, spacing, and image behavior. Check the [field selection guide](../typerocket-v7/references/field-selection.md) for media pickers, image placement, and other built-in editor controls before creating your own.

## Implement the section

1. Put the admin fields in an application-owned component class. Use `$this->form()` so the fields inherit the Builder's instance group and existing data. Organize them with `tr_tabs()`. Use **Content** for copy and media, **Calls to Action** or the project's **Buttons** label for links and buttons, **Design** for appearance, and **Advanced** for technical settings such as an optional section ID. Add other tabs when they match how editors work on the section. Tab labels organize the editor without changing the saved field paths. Put calls to action in a **Buttons Repeater**, with one label and destination per row. A two-button hero still uses a Repeater. Set the editor limit to two and let row order determine primary and secondary styling unless the design calls for a style saved on each button.
2. Keep `render(array $data, array $info)` small. Pass the component values and metadata to an application view with `tr_view(...)->render()`. Put the section markup in that view. Pick defaults for missing values and use the site's frontend helpers for media, links, and headings.
3. Build conditional CSS classes with the PHP `TypeRocket\Utility\Str::classNames()` helper. `tr_class_names()` calls the same helper where the starter exposes it. Keep class names as known literals keyed to conditions such as whether an image exists or which layout option is selected.
4. Register the class under its stable key in the project's component registry and add that key to the Builder group used by the field. Confirm the component appears in the picker. Include its matching grayscale thumbnail at the configured `urls.components` URL. Use the companion `typerocket-v7-builder-tiles` skill when a tile needs to be created or revised.

Read [Component implementation](references/component.md) for a v7 class and view example, registration, field paths, and Pro boundaries.

Use the companion `typerocket-v7-admin-ui` skill when installed for visual options such as palette and alignment, and for laying out related fields within a tab. [TypeRocket tabs](https://typerocket.com/docs/v7/tabs/)

## Verify in the editor and on the page

Add two instances of the section and confirm switching tabs in one instance leaves the other instance's controls in place. Save, reload, and check that each instance keeps its own values. For CTA Repeaters, test zero, one, and multiple buttons, reordering, the editor limit when configured, and save and reload. Test any Pro actions you use, such as cloning. Check the picker thumbnail and the frontend with and without optional media and calls to action. For existing sections, test a record saved before the change.
