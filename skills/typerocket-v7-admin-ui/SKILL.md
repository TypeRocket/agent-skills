---
name: typerocket-v7-admin-ui
description: Choose and lay out TypeRocket v7 admin form controls, including visual radio groups for alignment, palettes and layouts, and responsive rows and columns in Builder tabs, metaboxes and Repeaters.
---

# TypeRocket v7 admin UI

Work in the existing TypeRocket form or Builder tab. Keep its form binding, nested input names, stored option values, defaults, and save behavior when changing how choices appear. With a Builder component, get the form from `$this->form()` so every instance and Repeater row gets its own selection.

## Pick the control that communicates the choice

Before drawing a custom picker or styling a new control, check the [v7 field selection guide](../typerocket-v7/references/field-selection.md). A Pro Button Group, Icon picker, Image Position control, or Swatches field may already fit the editing task. Use the appropriate Core control when it meets the requirements.

| Choice | Prefer |
| --- | --- |
| Text alignment | A compact radio group with the WordPress text-alignment glyphs. Offer only alignments the view implements. |
| Image position or layout alignment | A radio group with WordPress image or layout glyphs that show what moves. When a glyph cannot describe the resulting arrangement, use small diagrams of the actual layouts. |
| Named color schemes or theme palettes | Use [Pro Swatches](https://typerocket.com/docs/v7/field-swatches/) when the active form provides it. Show two real scheme colors and keep the names visible. On Open, use a labelled select or visual radios with the same stored keys. |
| Light or dark mode | Use the [Pro Button Group color modes preset](https://typerocket.com/docs/v7/field-button-group/) when the choice is specifically light or dark. Use Core radios when Open is the target. |
| A large list or choices that need text to make sense | The existing TypeRocket select or labelled radios. Keep media pickers and long copy fields as their usual controls. |

Check [WordPress Dashicons](https://developer.wordpress.org/resource/dashicons/) first in classic admin screens. Examples include `editor-alignleft`, `editor-aligncenter`, and `editor-alignright` for text; `align-left`, `align-center`, and `align-right` describe image or block positioning. Use [`@wordpress/icons`](https://developer.wordpress.org/block-editor/reference-guides/packages/packages-icons/) when the screen already uses the WordPress component or build stack. Verify the glyph meaning in the target editor. Use existing admin assets or locally bundled artwork and keep them scoped to the editor that uses them.

## Build accessible visual radios

TypeRocket Core has `$form->radio('…')->useImages()->setOptions($options)`. Image options are keyed by label, with each option holding `['src' => $url, 'value' => $storedValue]`. Use trusted local artwork URLs, preserve the stored values, and set the existing default with `setDefault()`.

Check the installed renderer before styling. The v7.0.1 image renderer makes labels focusable and handles Enter through TypeRocket’s admin script. For standard Tab, arrow key and Space behavior, use native, focusable radio inputs with visual labels if the installed image renderer needs an adapter. Keep one group name from the bound TypeRocket field, a visible group label or legend, and a name for each choice. With a named radio, treat the preview as decorative. Style checked and focus states independently and use the current WordPress admin palette. Test newly added components and repeated instances as well as fields rendered on page load.

## Arrange the fields

Use `$form->row($first, $second)` to place related controls together. When a row genuinely needs distinct stacks, use `$form->row()->withColumn($first, $second)->withColumn($third)`. Rows and columns are visual wrappers. Keep each field in the same form group.

Order controls by how editors make decisions. In a Design tab, start with the overall look such as the color scheme, then placement and layout, then refinements such as overlay strength. In a Content tab, follow the content’s reading order. Match the visual order to the DOM and keyboard order.

Share a row when fields serve a related decision and have similar control heights and visual weight. For example, put Section Height and Overlay Strength selects together and give a taller icon-radio group for Text Alignment its own row. Keep named palette swatches together with enough room for their labels. Align labels and control baselines within a row. Give long copy, rich editors, media pickers, and Repeaters the width they need. Use the width of the admin panel when deciding where to wrap, and stack before labels or controls clip. Match the project’s existing TypeRocket and WordPress admin sizing.

## Put tabs inside a Repeater row

When rows have optional settings beyond the main task, start with a Content tab and put secondary controls under Design and Advanced. For a CTA button, Content holds the label and URL, Design holds choices such as color, size and hover effect, and Advanced can hold the new-tab toggle. Leave simple label-and-link rows flat when tabs would add clicks.

Create field objects from the same `$form` as the Repeater. In a Builder component, use `$this->form()` and place the complete Repeater in the component’s Calls to Action tab. Pass the `Tabs` object into `setFields()` so TypeRocket can bind the fields to each row.

```php
$buttonTabs = tr_tabs()->layoutTop();

$buttonTabs->tab('Content', 'edit', [
    $form->text('Label'),
    $form->text('URL'),
]);

$buttonTabs->tab('Design', 'art', [
    $form->select('Button Color')->setOptions([
        'Default' => 'default',
        'Accent' => 'accent',
    ])->setDefault('default'),
    $form->select('Button Size')->setOptions([
        'Regular' => 'regular',
        'Large' => 'large',
    ])->setDefault('regular'),
    $form->select('Hover Effect')->setOptions([
        'None' => 'none',
        'Underline' => 'underline',
    ])->setDefault('none'),
]);

$buttonTabs->tab('Advanced', 'admin-generic', [
    $form->toggle('Open in New Tab'),
]);

echo $form->repeater('Buttons')->setTitle('Button')->setFields([$buttonTabs]);
```

To add a group heading and description, use `setFields([$form->fieldset('Button settings', 'Set the link and appearance.', $buttonTabs)])` in the same Repeater definition. Preserve existing field names and defaults. Test that one row’s tab selection and fields stay independent when another row is added or duplicated. [Tabbed buttons in a Repeater](https://typerocket.com/docs/v7/tabs/#section-tab-for-repeaters-tabbed-buttons)

## Review a real edit

Open a saved record and verify the current radio choices. Change a choice by keyboard, save it and reload, then compare what the site renders. Check visible focus, the checked state, and the accessible name of each group and option. Verify that identical controls in different Builder components or Repeater rows can select different values. Review one wide and one narrow admin panel with the sidebar open.
