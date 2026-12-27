<?php

namespace Constpb\Backuper;

trait SingletonTrait
{
    private static $instance;

    private function __construct()
    { }

    private function __clone()
    { }

    private function __wakeup()
    { }

    private function __sleep()
    { }

    public static function getInstance(): static
    {
        if (!isset(self::$instance)) {
            self::$instance = new static();
        }

        return self::$instance;
    }
}