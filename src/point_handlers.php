<?php

use Constpb\Backuper\BackupPoint\FileBackupPoint;
use Constpb\Backuper\BackupPoint\GoogleDriveBackupPoint;
use Constpb\Backuper\PointHandler\FileBackupPointHandler;
use Constpb\Backuper\PointHandler\GoogleDriveBackupPointHandler;

return [
    FileBackupPoint::class => FileBackupPointHandler::class,
    GoogleDriveBackupPoint::class => GoogleDriveBackupPointHandler::class,
];