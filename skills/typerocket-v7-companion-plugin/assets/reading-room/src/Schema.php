<?php

namespace Example\ReadingRoom;

use TypeRocket\Database\Migrate;

class Schema
{
    private const OPTION = 'reading_room_schema';
    private const VERSION = 1;

    public static function isReady(): bool
    {
        return (int) get_option(self::OPTION, 0) >= self::VERSION;
    }

    public static function upgrade(): void
    {
        if (self::isReady()) {
            return;
        }

        $bufferLevel = ob_get_level();

        try {
            $runner = new Migrate(
                dirname(__DIR__) . '/database/migrations',
                null,
                'reading_room_migrations'
            );

            if ($runner->getMigrationsNotRun()) {
                $runner->runMigrationDirectory('up', PHP_INT_MAX);
            }
        } catch (\Exception $exception) {
            // A failed PHP migration can leave the runner's output buffer open.
            while (ob_get_level() > $bufferLevel) {
                ob_end_clean();
            }

            error_log('Reading Room migration failed: ' . $exception->getMessage());
            return;
        }

        update_option(self::OPTION, self::VERSION);
    }
}
