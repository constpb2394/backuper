<?php

namespace Constpb\Backuper\PointHandler;

use Constpb\Backuper\BackupPoint\BackupPoint;
use Constpb\Backuper\Exception\HandlerException;

interface BackupPointHandlerInterface
{
    public function isDir(BackupPoint $backupPoint): bool;

    /**
     * @return BackupPoint[]
     *
     * @throws HandlerException
     */
    public function getDirContent(BackupPoint $backupPoint): array;

    public function createDir(string $path): bool;

    /**
     * @throws HandlerException
     */
    public function getFile(BackupPoint $backupPoint): string;

    public function writeFile(string $localFilePath, BackupPoint $target): bool;
}