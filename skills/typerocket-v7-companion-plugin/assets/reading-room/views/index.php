<?php
$addUrl = admin_url('admin.php?page=rr_reading_lists_add');
?>
<p><a class="button button-primary" href="<?php echo esc_url($addUrl); ?>">Add reading list</a></p>
<?php if (empty($lists) || count($lists) === 0) : ?>
    <p>No reading lists yet.</p>
<?php else : ?>
    <table class="widefat striped">
        <thead><tr><th scope="col">Name</th></tr></thead>
        <tbody>
        <?php foreach ($lists as $list) : ?>
            <tr><td><a href="<?php echo esc_url(add_query_arg([
                'page' => 'rr_reading_lists_edit',
                'route_id' => $list->getID(),
            ], admin_url('admin.php'))); ?>"><?php echo esc_html($list->name); ?></a></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
