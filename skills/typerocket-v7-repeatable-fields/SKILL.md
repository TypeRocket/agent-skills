---
name: typerocket-v7-repeatable-fields
description: Choose and configure TypeRocket v7 Repeater and Matrix fields whenever editors need a collection they can add to, remove from, or reorder. Use for repeating items such as buttons, schedules, links, cards, or mixed component lists, including cases where the user asks for a second item without naming a repeatable field.
---

# TypeRocket v7 repeatable fields

When a requirement mentions a list, a repeatable item, an optional second item, or blocks editors can reorder, check the TypeRocket form before adding fixed slots or custom controls. Identify the item, the fields it needs, who owns the data, and whether order matters.

| What the editor needs | Use |
| --- | --- |
| Rows with the same fields, even if there can only be one or two | **Repeater**. Two optional hero buttons are one list of button rows. A style selector inside each row can handle different appearances. |
| Rows with different fields depending on which type the editor adds | **Matrix**. A single event-details list can mix venue blocks, hours, and contact blocks. |
| Full page sections selected from visual thumbnails | **Builder**. Use the Page Builder skill for the picker, components, and views. A Builder section can itself contain a Repeater for its buttons or cards. |
| References to records maintained elsewhere | Use an existing relationship or a multi-select Search field. A Repeater can hold a reference plus settings specific to this occurrence. |
| A spreadsheet of cells or a few permanent, independently named settings | Use Data Grid for spreadsheet editing, or ordinary fields for fixed settings. |

## Configure the collection

- For a Repeater, build the row's fields from the same form and pass them to `setFields()`. Give rows a meaningful `setTitle()`. Set a `setLimit()` where the editor or design calls for it. Put infrequent row settings in tabs or a fieldset when it helps.
- For a Matrix, define each type as a `TypeRocket\Template\Component`, using `$this->form()` inside `fields()`. Register stable component keys and give the field a component group or an explicit list via `setOptions()`. Keep the set of selectable types as small as the task allows.
- Repeater and Matrix are available in Core. Check the installed edition and component features before relying on clone or naming. Use the [field selection guide](../typerocket-v7/references/field-selection.md) when choosing a field inside a row or component.
- Use a group before building the fields when the collection belongs under a group. Preserve existing field names, component keys, row order, and stored values when changing an editor. Treat generated row keys as identifiers, and keep the stored order when rendering.
- Enforce required values, maximum counts, and allowed component types in the actual save handler when they are business rules. The Repeater's editor limit and the Matrix's picker guide editing.

[See configuration examples, storage shapes, and verification checks](references/configuration.md). Use the admin UI skill for row layout and the general forms guidance for grouped or nested save paths.
