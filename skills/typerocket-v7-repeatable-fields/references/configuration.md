# Configure Repeaters and Matrix fields

Use TypeRocket's existing form binding. A meta box or registered term form can start with `tr_form()`. In a component, start with `$this->form()` to inherit the row's group and record.

## Repeater for buttons with shared fields

Even with a maximum of two, a single list lets editors add, remove, and reorder buttons. The position can determine primary and secondary appearance. Use a style field when the appearance needs to stay with the button when it moves.

```php
$buttons = $form->repeater('Buttons')
    ->setTitle('Button')
    ->setLimit(2)
    ->setFields([
        $form->text('Label'),
        $form->text('URL'),
    ]);

echo $buttons;
```

For longer rows, pass a `tr_tabs()` object to `setFields()` or place it inside `$form->fieldset()`. Keep frequently edited fields in the first tab. Use `confirmRemove()`, `hideMove()`, or `hideClear()` when the collection's workflow calls for those controls. If a row genuinely owns another list, pass a second Repeater as one of its fields. For example, a schedule can have day rows with session rows inside them. [Repeaters](https://typerocket.com/docs/v7/field-repeater/) · [Tabbed Repeater rows](https://typerocket.com/docs/v7/tabs/#section-tab-for-repeaters-tabbed-buttons)

## Matrix for a mix of component types

Start with the project's existing component registry and group. A Matrix whose field name is `event_details` looks for the `event_details` group by default. Use `setComponentGroup('event_details')` to select that group for a field with a different name, or `setOptions(['event_hours', 'event_contact'])` to specify the registered keys directly. The component group selects picker options. The form group and field name determine where the data is saved.

For a plugin or theme that cannot edit the site's registry, register its own component classes with the Core `typerocket_component_class` filter. Use keys unique to the integration and preserve the class supplied for unrelated keys. Each component's title appears in the picker. Keep keys stable when changing those labels.

```php
use TypeRocket\Template\Component;

class EventHours extends Component
{
    protected $title = 'Hours';

    public function fields()
    {
        echo $this->form()->text('Hours');
    }
}

class EventContact extends Component
{
    protected $title = 'Contact';

    public function fields()
    {
        $form = $this->form();
        echo $form->text('Name');
        echo $form->text('Email');
    }
}

add_filter('typerocket_component_class', static function ($class, $type) {
    return match ($type) {
        'my_events_hours' => EventHours::class,
        'my_events_contact' => EventContact::class,
        default => $class,
    };
}, 10, 2);
```

Register the classes from the application bootstrap so they can resolve on both editor render and the request that adds a Matrix item. Then render the field in the form:

```php
echo $form->matrix('Event Details')
    ->setOptions(['my_events_hours', 'my_events_contact']);
```

These example classes define admin fields. For public output, implement each component's `render()` or use the application's existing view for that component. In stock v7, Matrix uses a dropdown and supports controls such as `confirmRemove()`. Repeater's `setLimit()` belongs to Repeater, so enforce a required Matrix count at save time. [Matrix](https://typerocket.com/docs/v7/field-matrix/) · [Builder](https://typerocket.com/docs/v7/field-builder/) · [Component registration](https://typerocket.com/docs/v7/extension-page-builder/#section-components)

## Preserve storage and verification

- A Repeater stores `row_key → fields`. A Matrix stores `row_key → component_key → fields`. Set the form group before building fields. For a grouped Buttons Repeater, `settings.buttons.?.label` can walk the row keys in TypeRocket's validator when the fields array starts at `settings`'s parent. For a Matrix, validate each row against the rules for its selected component.
- Plan a compatible read path or migrate existing values if converting fixed slots to a list or a Repeater to a Matrix. The extra component level changes the saved shape. Check for code that reads the old structure before changing it.
- Test empty, populated, cleared, reordered, and reloaded collections. Include the maximum and an over-limit submission if a maximum matters to the save. For Matrix, add each allowed type, mix the types in one list, and check that type-specific values still render after reload. For nested lists, verify two outer rows keep their own inner rows.
- For custom JavaScript, initialize added live rows through `TypeRocket.repeaterCallbacks`, which covers Repeater and Matrix. Make initialization safe to rerun and skip inert templates. Give the built-in controls a chance to handle ordinary nesting and tabs first. [Form save walkthrough](https://typerocket.com/docs/v7/forms/#section-example-save-a-grouped-nested-repeater) · [JavaScript hooks](https://typerocket.com/docs/v7/javascript-hooks/)
