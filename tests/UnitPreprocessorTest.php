<?php

use Constpb\Backuper\BackupPoint\FileBackupPoint;
use Constpb\Backuper\BackupUnit;
use Constpb\Backuper\Service\BackupPointsMapper;
use Constpb\Backuper\Service\UnitPreprocessor;
use PHPUnit\Framework\TestCase;

class UnitPreprocessorTest extends TestCase
{

    public function setUp(): void
    {
        $this->unitPreprocessor = new UnitPreprocessor(new BackupPointsMapper());
    }

    public function testPreProcessing(): void
    {
        $source = new FileBackupPoint(__DIR__ . DIRECTORY_SEPARATOR . 'test-unit' . DIRECTORY_SEPARATOR . 'source');

        $target1 = new FileBackupPoint(__DIR__ . DIRECTORY_SEPARATOR . 'test-unit' . DIRECTORY_SEPARATOR . 'target1');
        $target2 = new FileBackupPoint(__DIR__ . DIRECTORY_SEPARATOR . 'test-unit' . DIRECTORY_SEPARATOR . 'target2');

        $unit = new BackupUnit('test', $source, [$target1, $target2]);

        $task = $this->unitPreprocessor->preprocess($unit);

        $this->assertCount(4, $task->getPointsMap());
    }
}