<?php

namespace Constpb\Backuper\Copier;

use Constpb\Backuper\BackupPoint\BackupPoint;
use Constpb\Backuper\Exception\HandlerException;
use Constpb\Backuper\HandlerPool\BackupPointHandlersPool;
use Constpb\Backuper\Copier\CopierInterface;

class Copier implements CopierInterface
{

    private BackupPointHandlersPool $handlersPool;

    public function __construct()
    {
        $this->handlersPool = BackupPointHandlersPool::getInstance();
    }

    /**
     * @inheritDoc
     */
    public function copy(BackupPoint $from, BackupPoint $to): bool
    {
        $sourceHandler = $this->handlersPool->getHandler($from);
        $targetHandler = $this->handlersPool->getHandler($to);

        $localFilePath = $sourceHandler->getFile($from);
        $targetHandler->writeFile($localFilePath, $to);

        return true;
    }
}