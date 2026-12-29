<?php

namespace Constpb\Backuper\PointHandler;

class BackupPointHandlerBase
{
    private static $instance;

    private function __construct()
    { }

    private function __clone()
    { }

    public static function getInstance(): static
    {
        if (!isset(self::$instance)) {
            self::$instance = new static();
        }

        return self::$instance;
    }
}