<?php

use Constpb\Backuper\BackupPoint\FileBackupPoint;
use Constpb\Backuper\HandlerPool\BackupPointHandlersPool;
use Constpb\Backuper\Service\BackupPointsMapper;
use PHPUnit\Framework\TestCase;

class BackupPointsMapperTest extends TestCase
{

    public function setUp(): void
    {
        $this->service = new BackupPointsMapper();
    }

    public function testMappingSourceIsDir()
    {
        $source = new FileBackupPoint(__DIR__ . DIRECTORY_SEPARATOR . 'test-mapper');

        $target1 = new FileBackupPoint(__DIR__ . DIRECTORY_SEPARATOR . 'target1');
        $target2 = new FileBackupPoint(__DIR__ . DIRECTORY_SEPARATOR . 'target2');

        $points = $this->service->map($source, [$target1, $target2], BackupPointHandlersPool::getInstance()->getHandler($source));

        $this->assertCount(6, $points);
    }
}