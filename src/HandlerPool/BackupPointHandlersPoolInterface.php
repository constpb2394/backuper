<?php

namespace Constpb\Backuper\HandlerPool;

use Constpb\Backuper\BackupPoint\BackupPoint;
use Constpb\Backuper\PointHandler\BackupPointHandlerInterface;

interface BackupPointHandlersPoolInterface
{
    public function getHandler(BackupPoint $backupPoint): BackupPointHandlerInterface;
}