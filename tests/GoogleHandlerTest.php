<?php

use Constpb\Backuper\BackupPoint\GoogleDriveBackupPoint;
use Constpb\Backuper\Exception\BackuperException;
use Constpb\Backuper\PointHandler\GoogleDriveBackupPointHandler;
use Google\Client;
use Google\Service\Drive;
use PHPUnit\Framework\TestCase;

class GoogleHandlerTest extends TestCase
{

    public const string GOOGLE_CONFIG = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'google_client_secret.json';

    public function setUp(): void
    {
        $this->handler = GoogleDriveBackupPointHandler::getInstance();

        $this->client = new Client();

        try {
            $this->client->setAuthConfig(self::GOOGLE_CONFIG);
        } catch (Exception $exception) {
            throw new BackuperException($exception->getMessage(), $exception->getCode(), $exception);
        }

        $this->client->addScope(Drive::DRIVE);
        $saved = json_decode(file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'google_access_token.json'), true);
        $token = $this->client->fetchAccessTokenWithRefreshToken($saved['refresh_token']);
        if (isset($token['error'])) {
            exit('Ошибка авторизации: ' . $token['error'] . "\n");
        }
        $this->client->setAccessToken($token);

    }

    public function testIsDir()
    {
        $point = new GoogleDriveBackupPoint(
            DIRECTORY_SEPARATOR . 'test1' .
            DIRECTORY_SEPARATOR . 'test1_1',
            $this->client);

        $result = $this->handler->isDir($point);

        $this->assertTrue($result);
    }

    public function testGetDirContent()
    {
        $point = new GoogleDriveBackupPoint(
            DIRECTORY_SEPARATOR . 'test1' .
            DIRECTORY_SEPARATOR . 'test1_1',
            $this->client);

        $result = $this->handler->getDirContent($point);

        $this->assertIsArray($result);
        $this->assertCount(3, $result);
        $this->assertEquals(
            DIRECTORY_SEPARATOR . 'test1' .
            DIRECTORY_SEPARATOR . 'test1_1' .
            DIRECTORY_SEPARATOR . 'file_1_1_write.txt',
            $result[0]->getUri()
        );$this->assertEquals(
            DIRECTORY_SEPARATOR . 'test1' .
            DIRECTORY_SEPARATOR . 'test1_1' .
            DIRECTORY_SEPARATOR . 'test1_1_1',
            $result[1]->getUri()
        );
        $this->assertEquals(
            DIRECTORY_SEPARATOR . 'test1' .
            DIRECTORY_SEPARATOR . 'test1_1' .
            DIRECTORY_SEPARATOR . 'file1_1.txt',
            $result[2]->getUri()
        );
    }

    public function testCreateFolder()
    {
        $point = new GoogleDriveBackupPoint(
            DIRECTORY_SEPARATOR . 'test1' .
            DIRECTORY_SEPARATOR . 'test1_1'.
            DIRECTORY_SEPARATOR . 'test1_1_1' .
            DIRECTORY_SEPARATOR . 'created_folder',
            $this->client);

        $result = $this->handler->createDir($point);

        $this->assertTrue($this->handler->isDir($point));

        $drive = new Drive($point->getClient());
        $drive->files->delete($result);
    }

    public function testGetFile()
    {
        $point = new GoogleDriveBackupPoint(
            DIRECTORY_SEPARATOR . 'test1' .
            DIRECTORY_SEPARATOR . 'test1_1'.
            DIRECTORY_SEPARATOR . 'file1_1.txt',
            $this->client);

        $result = $this->handler->getFile($point);

        $this->assertFileExists($result);
    }

    public function testWriteFile()
    {
        $source = new GoogleDriveBackupPoint(
            DIRECTORY_SEPARATOR . 'test1' .
            DIRECTORY_SEPARATOR . 'test1_1'.
            DIRECTORY_SEPARATOR . 'file_1_1_write.txt',
            $this->client);

        $target = new GoogleDriveBackupPoint(
            DIRECTORY_SEPARATOR . 'test1' .
            DIRECTORY_SEPARATOR . 'test1_2',
            $this->client);

        $path = $this->handler->getFile($source);

        $this->handler->writeFile($path, $target);

        $this->assertTrue(true);
    }
}