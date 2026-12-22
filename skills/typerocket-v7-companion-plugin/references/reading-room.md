# Try an Open companion plugin

[Reading Room](../assets/reading-room/) is an adaptation example. It uses only Open APIs and loads beside the existing TypeRocket v7 WordPress plugin. Use a development site with WordPress 7.2 or later and PHP 8.4 or later.

1. Copy the `reading-room` folder into the site's WordPress plugins directory. Run `composer install --no-dev --optimize-autoloader` in your copy and include `vendor/` when packaging it.
2. Activate TypeRocket v7 Open and Reading Room. Open **Books** and save a book with an author name. Open **Books → Shelves** and add a shelf with a contact email. Try invalid values and reopen both editors to check the stored metadata.
3. With pretty permalinks and TypeRocket routing enabled, visit `/reading-room/catalog.json/` for the public catalog. Only published, unprotected books appear. WordPress still owns the book archive and native editor.
4. Open **Reading Lists** to add or edit a row in the custom table. The index uses a WordPress admin table and the add and edit screens share a TypeRocket form. Keep the examples of capability checks, nonce verification, and field validation when adapting the code.
5. To test an upgrade, create a second copy with a higher plugin header version, a new migration file, and a higher `Schema::VERSION`. ZIP the `reading-room` directory and replace the existing active plugin through WordPress. On the next authorized admin request, check the new column or table, confirm the existing rows survived, and compare the `reading_room_migrations` option before and after another admin reload.

Verified through HTTP against WordPress 7.2 with PHP 8.4.29 and TypeRocket v7 Open. The trial covered grouped book and shelf values, invalid metadata and custom-table input, custom-table create/edit/reload, a public feed, missing nonce and subscriber denial, activation, WordPress ZIP replacement, and deactivation/reactivation.
