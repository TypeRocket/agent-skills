<?php
/**
 * Plugin Name: Reading Room
 * Description: A companion plugin for TypeRocket v7.
 * Version: 1.0.0
 * Requires at least: 7.2
 * Requires PHP: 8.4
 */

use Example\ReadingRoom\Controllers\BookController;
use Example\ReadingRoom\Controllers\ReadingListController;
use Example\ReadingRoom\Controllers\ShelfController;
use Example\ReadingRoom\Models\Book;
use Example\ReadingRoom\Models\Shelf;
use Example\ReadingRoom\Schema;
use TypeRocket\Core\System;

defined('ABSPATH') || exit;

require_once __DIR__ . '/vendor/autoload.php';

register_activation_hook(__FILE__, static function () {
    if (class_exists(System::class)) {
        Schema::upgrade();
        System::updateSiteState('flush_rewrite_rules');
    }
});

register_deactivation_hook(__FILE__, static function () {
    if (class_exists(System::class)) {
        System::updateSiteState('flush_rewrite_rules');
    }
});

add_action('typerocket_loaded', static function () {
    $books = tr_post_type('Book', 'Books', [
        'rewrite' => ['slug' => 'reading-room-books'],
    ], Book::POST_TYPE);
    $books->setModelClass(Book::class)->setHandler(BookController::class);

    tr_meta_box('Book Details')->apply($books)->setCallback(static function () {
        $form = tr_form()->setGroup('rr_book_details');
        echo $form->text('Author Name');
    });

    tr_taxonomy('Shelf', 'Shelves', [], Shelf::TAXONOMY)
        ->addPostType($books)
        ->setModelClass(Shelf::class)
        ->setHandler(ShelfController::class)
        ->setMainForm(static function () {
            $form = tr_form()->setGroup('rr_shelf_details');
            echo $form->text('Contact Email');
        });

    $settings = ['capability' => 'manage_options'];
    $handler = ReadingListController::class;
    $index = tr_page('rr_reading_lists', 'index', 'Reading Lists', $settings, $handler);
    $index->setIcon('list-view');
    $index->addPage(tr_page('rr_reading_lists', 'add', 'Add Reading List', $settings, $handler)
        ->mapAction('POST', 'create'));
    $index->addPage(tr_page('rr_reading_lists', 'edit', 'Edit Reading List', $settings, $handler)
        ->mapAction('PUT', 'update')->removeMenu());

    // Run after TypeRocket boots and before the Page responders at admin_init priority 10.
    add_action('admin_init', static function () {
        if (current_user_can('manage_options')) {
            Schema::upgrade();
        }
    }, 9);
});

add_action('typerocket_routes', static function () {
    tr_route()->get()->match('reading-room/catalog\.json')->do([BookController::class, 'catalog']);
});
