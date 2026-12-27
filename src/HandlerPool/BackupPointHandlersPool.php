<?php

namespace Constpb\Backuper\HandlerPool;

use Constpb\Backuper\BackupPoint\BackupPoint;
use Constpb\Backuper\PointHandler\BackupPointHandlerInterface;
use Constpb\Backuper\SingletonTrait;

class BackupPointHandlersPool implements BackupPointHandlersPoolInterface
{

    use SingletonTrait;

    private const string POOL_CONFIG_NAME = "point_handlers.php";

    public function getHandler(BackupPoint $backupPoint): BackupPointHandlerInterface
    {
        $pool = require __DIR__
            . DIRECTORY_SEPARATOR
            . '..'
            . DIRECTORY_SEPARATOR
            . self::POOL_CONFIG_NAME;

        $handler = $pool[$backupPoint::class];

        return new $handler();
    }
}