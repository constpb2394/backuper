<?php

namespace Constpb\Backuper\PointHandler;

use Constpb\Backuper\BackupPoint\BackupPoint;
use Constpb\Backuper\BackupPoint\GoogleDriveBackupPoint;
use Constpb\Backuper\Exception\HandlerException;
use finfo;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;
use Google\Service\Exception;
use GuzzleHttp\Psr7\Response;

class GoogleDriveBackupPointHandler extends BackupPointHandlerBase implements BackupPointHandlerInterface
{
    public const string TMP_FILE_DIR = __DIR__ . '/../../tmp/files/';

    /**
     * @inheritDoc
     */
    public function isDir(BackupPoint $backupPoint): bool
    {
        if(!($backupPoint instanceof GoogleDriveBackupPoint))
        {
            throw new HandlerException("Point must be compatible with Google Drive BackupPointHandler");
        }

        $drive = new Drive($backupPoint->getClient());

        $path = $backupPoint->getUri();
        $segments = array_filter(explode(DIRECTORY_SEPARATOR, $path), function ($item) {
            return $item !== '';
        });

        $parentId = '';
        foreach ($segments as $folderName) {
            $escapedName = str_replace("'", "\\'", $folderName);

            $q = "name = '{$escapedName}' "
                . "and mimeType = 'application/vnd.google-apps.folder' "
                . ($parentId ? "and '{$parentId}' in parents " : "")
                . "and trashed = false";

            try {
                $results = $drive->files->listFiles([
                    'q' => $q,
                    'fields' => 'files(id, name)',
                    'pageSize' => 1
                ]);
            } catch (Exception $exception) {
                throw new HandlerException($exception->getMessage(), $exception->getCode(), $exception);
            }

            $files = $results->getFiles();

            if (empty($files)) {
                return false;
            }

            $parentId = $files[0]->getId();
        }

        return true;
    }

    /**
     * @inheritDoc
     */
    public function getDirContent(BackupPoint $backupPoint): array
    {
        if(!($backupPoint instanceof GoogleDriveBackupPoint))
        {
            throw new HandlerException("Point must be compatible with Google Drive BackupPointHandler");
        }

        if (!$this->isDir($backupPoint)) {
            throw new HandlerException("Is not a directory " . $backupPoint->getUri());
        }

        $drive = new Drive($backupPoint->getClient());

        $path = $backupPoint->getUri();
        $parentId = $this->getFolderId($path, $drive);

        $q = "'{$parentId}' in parents "
            . "and trashed = false";

        try {
            $results = $drive->files->listFiles([
                'q' => $q,
                'fields' => 'files(id, name)',
            ]);
        } catch (Exception $exception) {
            throw new HandlerException($exception->getMessage(), $exception->getCode(), $exception);
        }

        $files = $results->getFiles();

        $points = [];
        foreach ($files as $file) {
            $name = $file->getName();

            $points[] = new GoogleDriveBackupPoint($backupPoint->getUri() . DIRECTORY_SEPARATOR . $name, $backupPoint->getClient());
        }

        return $points;
    }

    /**
     * @inheritDoc
     */
    public function createDir(BackupPoint $backupPoint): string
    {
        if(!($backupPoint instanceof GoogleDriveBackupPoint))
        {
            throw new HandlerException("Point must be compatible with Google Drive BackupPointHandler");
        }

        $drive = new Drive($backupPoint->getClient());

        $segments = array_filter(explode(DIRECTORY_SEPARATOR, $backupPoint->getUri()), function ($item) {
            return $item !== '';
        });

        $parentId = '';
        $path='';
        foreach ($segments as $folderName) {
            $escapedName = str_replace("'", "\\'", $folderName);
            $path .= DIRECTORY_SEPARATOR . $folderName;

            if ($this->isDir(new GoogleDriveBackupPoint($path, $backupPoint->getClient()))) {
                $parentId = $this->getFolderId($path, $drive);

                continue;
            }

            $fm = new DriveFile();
            $fm->setName($escapedName);
            $fm->setMimeType('application/vnd.google-apps.folder');
            $fm->setParents([$parentId]);

            try {
                $folder = $drive->files->create($fm, ['fields' => 'id']);
            } catch (Exception $exception) {
                throw new HandlerException($exception->getMessage(), $exception->getCode(), $exception);
            }

            $parentId = $folder->getId();

        }

        return $parentId;
    }

    /**
     * @inheritDoc
     */
    public function getFile(BackupPoint $backupPoint): string
    {
        if(!($backupPoint instanceof GoogleDriveBackupPoint))
        {
            throw new HandlerException("Point must be compatible with Google Drive BackupPointHandler");
        }

        if ($this->isDir($backupPoint)) {
            throw new HandlerException("Is not a file " . $backupPoint->getUri());
        }

        $drive = new Drive($backupPoint->getClient());

        $path = $backupPoint->getUri();
        $segments = array_filter(explode(DIRECTORY_SEPARATOR, $path), function ($item){
            return $item !== '';
        });

        $folderName = array_pop($segments);

        $parentId = $this->getFolderId(implode(DIRECTORY_SEPARATOR, $segments), $drive);

        $escapedName = str_replace("'", "\\'", $folderName);

        $q = "name = '{$escapedName}' "
            . "and '{$parentId}' in parents "
            . "and trashed = false";

        try {
            $results = $drive->files->listFiles([
                'q' => $q,
                'fields' => 'files(id, name)',
                'pageSize' => 1
            ]);
        } catch (Exception $exception) {
            throw new HandlerException($exception->getMessage(), $exception->getCode(), $exception);
        }

        $files = $results->getFiles();

        if (empty($files)) {
            throw new HandlerException("File not found " . $backupPoint->getUri());
        }

        $file = $files[0];

        /** @var Response $response */
        $response = $drive->files->get($file->getId(), ['alt' => 'media']);
        $content = $response->getBody()->getContents();

        $localFilePath = self::TMP_FILE_DIR . $file->getName();

        if (!is_dir(dirname($localFilePath))) {
            mkdir(dirname($localFilePath), 0766, true);
        }

         $result = file_put_contents($localFilePath, $content);

         if ($result === false) {
             throw new HandlerException("Error writing file " . $localFilePath);
         }

        return $localFilePath;
    }

    public function writeFile(string $localFilePath, BackupPoint $target): string
    {
        if(!($target instanceof GoogleDriveBackupPoint))
        {
            throw new HandlerException("Point must be compatible with Google Drive BackupPointHandler");
        }

        $drive = new Drive($target->getClient());

        $folderId = $this->createDir($target);

        $fm = new DriveFile();
        $fm->setName(basename($localFilePath));
        $fm->setParents([$folderId]);

        $content = file_get_contents($localFilePath);

        if ($content === false) {
            throw new HandlerException("Unable to read file " . $localFilePath);
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($localFilePath);

        // If detection fails, fallback to a generic binary type
        if ($mimeType === false) {
            $mimeType = 'application/octet-stream';
        }

        try {
            $file = $drive->files->create($fm, [
                    'fields' => 'id',
                    'data' => $content,
                    'mimeType' => $mimeType,
                    'uploadType' => 'multipart'
                ]
            );
        } catch (Exception $exception) {
            throw new HandlerException($exception->getMessage(), $exception->getCode(), $exception);
        }

        return $file->getId();
    }

    /**
     * @throws HandlerException
     */
    private function getFolderId(string $uri, Drive $drive): string
    {
        $segments = array_filter(explode(DIRECTORY_SEPARATOR, $uri), function ($item) {
            return $item !== '';
        });

        $parentId = '';
        foreach ($segments as $folderName) {
            $escapedName = str_replace("'", "\\'", $folderName);

            $q = "name = '{$escapedName}' "
                . "and mimeType = 'application/vnd.google-apps.folder' "
                . ($parentId ? "and '{$parentId}' in parents " : "")
                . "and trashed = false";

            try {
                $results = $drive->files->listFiles([
                    'q' => $q,
                    'fields' => 'files(id, name)',
                    'pageSize' => 1
                ]);
            } catch (Exception $exception) {
                throw new HandlerException($exception->getMessage(), $exception->getCode(), $exception);
            }

            $files = $results->getFiles()[0];

            $parentId = $files->getId();
        }

        return $parentId;
    }

}