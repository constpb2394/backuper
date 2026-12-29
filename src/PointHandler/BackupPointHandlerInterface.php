<?php

namespace Constpb\Backuper\PointHandler;

use Constpb\Backuper\BackupPoint\BackupPoint;
use Constpb\Backuper\Exception\HandlerException;

interface BackupPointHandlerInterface
{
    /**
     * @throws HandlerException
     */
    public function isDir(BackupPoint $backupPoint): bool;

    /**
     * @return BackupPoint[]
     *
     * @throws HandlerException
     */
    public function getDirContent(BackupPoint $backupPoint): array;

    /**
     * @throws HandlerException
     */
    public function createDir(BackupPoint $backupPoint): string;

    /**
     * @throws HandlerException
     */
    public function getFile(BackupPoint $backupPoint): string;

    /**
     * @throws HandlerException
     */
    public function writeFile(string $localFilePath, BackupPoint $target): string;
}