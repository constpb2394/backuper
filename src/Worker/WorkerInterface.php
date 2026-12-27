<?php

namespace Constpb\Backuper\Worker;

use Constpb\Backuper\BackupPoint\BackupPoint;
use Constpb\Backuper\Task;

interface WorkerInterface
{
    /**
     * @param Task[] $tasks
     */
    public function doBackup(array $tasks): bool;
}