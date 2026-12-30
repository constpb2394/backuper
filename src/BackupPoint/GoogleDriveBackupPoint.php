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

//        $this->client = new Client();
//
//        try {
//            $this->client->setAuthConfig($this->clientConfigPath);
//        } catch (Exception $exception) {
//            throw new BackuperException($exception->getMessage(), $exception->getCode(), $exception);
//        }
//
//        $this->client->addScope(Drive::DRIVE);
//        $this->client->useApplicationDefaultCredentials();
    }

    public function getClient(): Client
    {
        return $this->client;
    }
}