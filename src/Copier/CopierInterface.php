<?php

namespace Constpb\Backuper\Copier;

use Constpb\Backuper\BackupPoint\BackupPoint;
use Constpb\Backuper\Exception\HandlerException;

interface CopierInterface
{
    /**
     * @throws HandlerException
     */
    public function copy(BackupPoint $from, BackupPoint $to): bool;
}