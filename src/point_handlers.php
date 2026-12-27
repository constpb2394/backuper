<?php

use Constpb\Backuper\BackupPoint\FileBackupPoint;
use Constpb\Backuper\PointHandler\FileBackupPointHandler;

return [
    FileBackupPoint::class => FileBackupPointHandler::class,
];