<?php

namespace Constpb\Backuper\PointHandler;

use Constpb\Backuper\BackupPoint\BackupPoint;
use Constpb\Backuper\BackupPoint\FileBackupPoint;
use Constpb\Backuper\Exception\HandlerException;
use Constpb\Backuper\PointHandler\BackupPointHandlerInterface;

class FileBackupPointHandler implements BackupPointHandlerInterface
{

    public function isDir(BackupPoint $backupPoint): bool
    {
        $path = $backupPoint->getUri();

        return is_dir($path);
    }

    /**
     * @inheritDoc
     */
    public function getDirContent(BackupPoint $backupPoint): array
    {
        if (!is_dir($backupPoint->getUri())) {
            throw new HandlerException('Is not a directory: ' . $backupPoint->getUri());
        }

        $dir = scandir($backupPoint->getUri());

        if(false === $dir) {
            throw new HandlerException('Error opening dir: ' . $backupPoint->getUri());
        }

        $dir = array_diff($dir, array('..', '.'));

        $points = [];
        foreach ($dir as $item) {
            $points[] = new FileBackupPoint($backupPoint->getUri() . DIRECTORY_SEPARATOR . $item);
        }

        return $points;
    }

    public function createDir(string $path): bool
    {
        return mkdir(dirname($path), 0766, true);
    }

    public function getFile(BackupPoint $backupPoint): string
    {
        if (is_dir($backupPoint->getUri())) {
            throw new HandlerException('Is not a file: ' . $backupPoint->getUri());
        }

        return $backupPoint->getUri();
    }

    public function writeFile(string $localFilePath, BackupPoint $target): bool
    {
        $this->createDir($target->getUri());

        return copy($localFilePath, $target->getUri());
    }
}