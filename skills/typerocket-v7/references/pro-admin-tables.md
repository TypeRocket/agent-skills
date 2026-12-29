# Use Pro Admin Tables for a custom resource

`tr_table()` renders a list of model records. Use it in a TypeRocket resource index view when editors need the built-in list controls. Confirm the active runtime is Pro and the helper is loaded. Storage, admin pages, forms, and controller authorization follow the [custom resource workflow](custom-resources.md). [Tables](https://typerocket.com/docs/v7/tables/) · [Custom Resources](https://typerocket.com/docs/v7/custom-resources/)

## Connect the list view to the resource

- When the index page convention resolves the model from the application namespace, `tr_table()` can infer it from the page context. Pass an explicit model for a plugin-owned or otherwise nonconventional model. Passing the model also works in a standard index.
- Keep the list on the registered index page so sorting, pagination, and row links use the correct page context. If rendering from a separate view context, use `setPage($indexPage)` with the actual TypeRocket Page where appropriate.
- Use `setColumns()` for an explicit display list and primary column, `setSearchColumns()` for the search choices, `setOrder()` for the initial order, and `setLimit()` for page size. Configure only the actions with handlers. A standard Edit link to an attached edit page passes the model ID in `route_args`. If your handler expects a different shape, set the route arguments explicitly with `setRouteArgsCallback()`.
- Escape user-entered output in column callbacks. Keep scope and permissions in the query and controller. Search and column settings configure the UI.

For example, this can replace the list markup in the Reading Room index view when Pro is available. Keep its existing add link and the registered index, add, and edit pages. The view queries via the table, so it does not need a separate preloaded listing.

```php
<?php

use Example\ReadingRoom\Models\ReadingList;

$table = tr_table(new ReadingList());
$table->setColumns([
    'name' => [
        'label' => 'Name',
        'sort' => true,
        'actions' => ['edit'],
        'callback' => static fn ($value, $record) => esc_html((string) $value),
    ],
    'id' => ['label' => 'ID', 'sort' => true],
], 'name');
$table->setSearchColumns(['name' => 'Name']);
$table->setOrder('id', 'DESC');
$table->setLimit(25);
$table->render();
```

## Add filters and actions when the workflow needs them

- Use `addSearchFormFilter()` for table-specific filter controls and `addSearchModelFilter()` to apply validated selections to that table’s query. When extending an existing table through `typerocket_table_model`, `typerocket_table_search`, or `typerocket_table_row_actions`, scope the hook to the intended table or model. The table supports `setTag()` and `hasTag()` for this. [Pro table hooks](https://typerocket.com/docs/v7/professional-hooks/#section-admin-tables)
- Add View or Delete only when those pages and actions exist. Delete defaults to the AJAX workflow. Check the nonce, method, and controller for the installed setup. Use `'delete_ajax' => false` for a link to the existing delete confirmation page.
- `setBulkActions()` supplies controls and submits selected row IDs in `bulk[]` and the selected action in `tr[tr_bulk_action]`. In the receiving handler, read the action with `Request::getFields('tr_bulk_action')`, allowlist it, validate the IDs, and authorize each record. Implement the operation in that handler.
- Check the populated and empty list, search with no matches, both sort directions, and paging while a filter is active. Open an Edit link and save the intended record. Test restricted access and verify that a separate table stays unaffected by custom hooks.
