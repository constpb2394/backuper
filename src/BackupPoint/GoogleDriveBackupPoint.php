<?php

namespace Constpb\Backuper\BackupPoint;

use Constpb\Backuper\Exception\BackuperException;
use Google\Client;
use Google\Exception;
use Google\Service\Drive;

class GoogleDriveBackupPoint extends BackupPoint
{

    public function __construct(
        private readonly string $uri,
        private readonly Client $client,
    ) {
        parent::__construct($this->uri);
    }

    public function getClient(): Client
    {
        return $this->client;
    }
}