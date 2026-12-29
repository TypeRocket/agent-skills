# Implement a component and its view

## Register the section

Use the application's `config/components.php` or its existing component registration hook. Add a registry entry that maps the component key to its class, then include the key in the group used by the Builder field. The conventional `builder` group is used by `$form->builder('Builder')`. A field can select a different group with `setComponentGroup()`.

Galaxy can scaffold the class and insert the registry entry with `php galaxy make:component feature_section FeatureSection "Feature section"`. Review the generated key and add it to the group. The thumbnail defaults to the **registered key**, so this example uses `feature_section.png` even though the class is named `FeatureSection`.

If you are wiring the whole page template, follow the app's existing Builder switch and field name. A standard template uses `tr_show_page_builder('use_builder')` and calls `tr_components_field('builder')` when active, with the theme's ordinary page template as the fallback. Keep the project's existing behavior for password-protected content.

[Page Builder](https://typerocket.com/docs/v7/extension-page-builder/) · [Field types](https://typerocket.com/docs/v7/field-types/)

## Define admin fields and hand off the view

For a new feature section, add this class under the configured application namespace. In the standard starter this is `app/Components/FeatureSection.php`.

```php
<?php

namespace App\Components;

use TypeRocket\Template\Component;

class FeatureSection extends Component
{
    protected $title = 'Feature section';

    public function fields()
    {
        $form = $this->form();
        $tabs = tr_tabs();

        $tabs->tab('Content', 'edit', [
            $form->text('Headline'),
            $form->textarea('Description'),
            $form->image('Image'),
        ]);
        $tabs->tab('Calls to Action', 'admin-links', [
            $form->repeater('Buttons')->setTitle('Button')->setLimit(2)->setFields([
                $form->text('Label'),
                $form->text('URL'),
            ]),
        ]);
        $tabs->tab('Design', 'art', [
            $form->select('Image Side')->setOptions(['Left' => 'left', 'Right' => 'right'])->setDefault('right'),
        ]);
        $tabs->tab('Advanced', 'admin-generic', [
            $form->text('Section ID')->setHelp('Optional anchor for links to this section.'),
        ]);

        $tabs->render();
    }

    public function render(array $data, array $info)
    {
        tr_view('visuals.builder.feature-section', compact('data', 'info'))->render();
    }
}
```

Each tab takes its own field objects built with the component's supplied form. TypeRocket handles the Builder row group. The TypeRocket.com Feature component follows the same frontend handoff and uses Content, Buttons, and Design tabs. Its theme-specific `class_names()` wrapper calls `tr_class_names()`. [Tabs](https://typerocket.com/docs/v7/tabs/)

## Add a color scheme field

For preset palettes in a Builder section on Pro, use `swatches()` with the component’s own form. Replace the sample hex pairs with the actual surface and foreground or accent colors the view renders. Keep the scheme choice in the Design tab. Add it alongside any existing Design controls.

```php
$form = $this->form();
$colorScheme = $form->swatches('Color Scheme')->setOptions([
    'Light' => ['#f7f4ee', '#27231f'],
    'Dark' => ['#27231f', '#f7f4ee'],
    'Forest' => ['#21382b', '#f7f4ee'],
])->setDefault('light');
```

Include `$colorScheme` in the existing Design tab’s field array. The example stores `light`, `dark`, or `forest` under `$data['color_scheme']`. Swatches derives its submitted keys from the labels. Compare those generated keys with existing saved values before replacing an older control or relabelling an option. If they differ, add a compatible read path or migrate the stored keys deliberately. In the view, map the selected key to an existing CSS class and use the project’s default scheme when the value is missing.

On Open, use a labelled `select()` or visual radio options mapped to the same keys. For a two-option light/dark *mode* switch with no named palette preview, Pro’s `buttonGroup('Color Mode', false)->colorModes()` provides the matching sun and moon controls. Verify two instances of the same component can save and reload different choices. [Swatches](https://typerocket.com/docs/v7/field-swatches/) · [Button Group presets](https://typerocket.com/docs/v7/field-button-group/)

## Use a Repeater for calls to action

Choose a Repeater when each item has the same fields and editors should be able to add, remove, or reorder those items. Hero buttons, social links, feature cards, and testimonials each fit that pattern. A hero with up to two buttons is still a list. Use `setLimit(2)` to cap the editor, and let the first complete button render as primary and the next as secondary. If a style must stay with a button as it moves, add a style selector to each row instead. Use an existing button field helper and view when the site already supplies them.

The Buttons Repeater saves rows under `$data['buttons']` in the component, each with a `label` and `url`. Use the saved row order and skip incomplete or unusable links. The editor limit controls the UI. Validate the submitted row count if the maximum is also a backend requirement. When converting a field already in use, migrate the saved values or keep a compatible read path and verify that existing sections still open with their buttons intact. [Repeaters](https://typerocket.com/docs/v7/field-repeater/)

When a button has several settings, put tabs within the Repeater row as well. Keep label and URL in Content, visual controls such as color and size in Design, and behavior such as opening a new tab in Advanced. Build the row tabs from `$this->form()` and place the Repeater in the component’s Calls to Action tab. [Tabbed buttons in a Repeater](https://typerocket.com/docs/v7/tabs/#section-tab-for-repeaters-tabbed-buttons)

## Render the section

Resolve the dot name against `paths.views`. The standard Composer root starter uses `resources/views/visuals/builder/feature-section.php` for this view. TypeRocket.com configures its views under the theme's `views/` directory instead. Use the actual configuration for the application. [Views](https://typerocket.com/docs/v7/views/)

```php
<?php

use TypeRocket\Utility\Str;

$imageId = absint($data['image'] ?? 0);
$image = $imageId ? wp_get_attachment_image($imageId, 'large') : '';
$imageSide = $data['image_side'] ?? 'right';
$anchor = sanitize_title($data['section_id'] ?? '');
$buttons = [];
foreach (is_array($data['buttons'] ?? null) ? $data['buttons'] : [] as $row) {
    $label = is_string($row['label'] ?? null) ? trim($row['label']) : '';
    $url = is_string($row['url'] ?? null) ? esc_url($row['url']) : '';

    if ($label !== '' && $url !== '') {
        $buttons[] = compact('label', 'url');
    }
}

$classes = Str::classNames('feature-section', [
    'feature-section--with-image' => $image !== '',
    'feature-section--image-left' => $image !== '' && $imageSide === 'left',
]);
?>
<section class="<?= esc_attr($classes); ?>"<?php if ($anchor !== '') : ?> id="<?= esc_attr($anchor); ?>"<?php endif; ?>>
    <div class="feature-section__content">
        <?php if (!empty($data['headline'])) : ?>
            <h2><?= esc_html($data['headline']); ?></h2>
        <?php endif; ?>
        <?= wpautop(esc_html($data['description'] ?? '')); ?>
        <?php if ($buttons) : ?>
            <div class="feature-section__buttons">
                <?php foreach ($buttons as $position => $button) : ?>
                    <?php $style = $position === 0 ? 'primary' : 'secondary'; ?>
                    <a class="feature-section__button--<?= esc_attr($style); ?>" href="<?= $button['url']; ?>"><?= esc_html($button['label']); ?></a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php if ($image !== '') : ?>
        <div class="feature-section__media"><?= $image; ?></div>
    <?php endif; ?>
</section>
```

Use the site's CSS or Sass for the base layout and modifiers. The helper takes a base string and a map of complete class names to truthy or falsey values. It also accepts an optional fallback string when none of the conditions match. Build the conditions from supported field values. Do not turn the saved value itself into an arbitrary class string.

## Add Pro behavior when the project uses it

Use `TypeRocket\Pro\Template\AdvancedComponent` in place of the base class when editors need to name or clone individual instances. Check for Pro before choosing advanced field methods such as `editor()`, `url()`, or `gallery()`. Use Page Builder Plus when the application specifically needs shared Block records or Builder revisions. Check which Page model is configured, the extension's existing migrations, and its revision trait before changing the setup. A normal component and its thumbnail use the base Builder workflow.

[Advanced components](https://typerocket.com/docs/v7/extension-page-builder/#section-dynamic-thumbnails-advanced-components) · [Page Builder Plus](https://typerocket.com/docs/v7/extension-page-builder-plus/)
