<?php

namespace Constpb\Backuper\HandlerPool;

use Constpb\Backuper\BackupPoint\BackupPoint;
use Constpb\Backuper\PointHandler\BackupPointHandlerInterface;

class BackupPointHandlersPool implements BackupPointHandlersPoolInterface
{
    private const string POOL_CONFIG_NAME = "point_handlers.php";

    private static $instance;

    private array $pool;

    private function __construct()
    {
        $this->pool = require_once __DIR__
            . DIRECTORY_SEPARATOR
            . '..'
            . DIRECTORY_SEPARATOR
            . self::POOL_CONFIG_NAME;

    }

    private function __clone()
    { }

    public static function getInstance(): static
    {
        if (!isset(self::$instance)) {
            self::$instance = new static();
        }

        return self::$instance;
    }

    /**
     * @inheritDoc
     */
    public function getHandler(BackupPoint $backupPoint): BackupPointHandlerInterface
    {
        $handler = $this->pool[$backupPoint::class];

        if (method_exists($handler, 'getInstance')) {
            return $handler::getInstance();
        }

        return new $handler();
    }
}