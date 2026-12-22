<?php

use TypeRocket\Database\Migration;

return new class($wpdb) extends Migration
{
    public function up(): void
    {
        $table = $this->prefix . 'rr_reading_lists';
        $collate = $this->database->get_charset_collate();

        $sql = $this->database->prepare(
            "CREATE TABLE IF NOT EXISTS %i (
                id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
                name varchar(100) NOT NULL,
                PRIMARY KEY (id)
            ) {$collate}",
            $table
        );

        if ($this->database->query($sql) === false) {
            throw new RuntimeException('Could not create the reading lists table.');
        }

        $columns = $this->database->get_col($this->database->prepare('SHOW COLUMNS FROM %i', $table));

        if (array_diff(['id', 'name'], $columns)) {
            throw new RuntimeException('The reading lists table is missing expected columns.');
        }
    }

    public function down(): void
    {
        $sql = $this->database->prepare('DROP TABLE IF EXISTS %i', $this->prefix . 'rr_reading_lists');

        if ($this->database->query($sql) === false) {
            throw new RuntimeException('Could not drop the reading lists table.');
        }
    }
};
