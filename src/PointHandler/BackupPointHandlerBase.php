<?php

namespace Constpb\Backuper\PointHandler;

class BackupPointHandlerBase
{
    private static array $instances;

    private function __construct()
    { }

    private function __clone()
    { }

    public static function getInstance(): static
    {
        if (!isset(static::$instances[static::class])) {
            static::$instances[static::class] = new static();
        }

        return static::$instances[static::class];
    }
}