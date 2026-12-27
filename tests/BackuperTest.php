<?php

use Constpb\Backuper\Backuper;
use Constpb\Backuper\BackupPoint\FileBackupPoint;
use Constpb\Backuper\BackupUnit;
use Constpb\Backuper\Copier\Copier;
use Constpb\Backuper\Service\BackupPointsMapper;
use Constpb\Backuper\Service\UnitPreprocessor;
use PHPUnit\Framework\TestCase;

class BackuperTest extends TestCase
{

    public function testBackuperFileUnits(): void
    {
        $sourcePoint = new FileBackupPoint(__DIR__ . DIRECTORY_SEPARATOR . 'test-backuper' . DIRECTORY_SEPARATOR . 'source');
        $target1 = new FileBackupPoint(__DIR__ . DIRECTORY_SEPARATOR . 'test-backuper' . DIRECTORY_SEPARATOR . 'target1');
        $target2 = new FileBackupPoint(__DIR__ . DIRECTORY_SEPARATOR . 'test-backuper' . DIRECTORY_SEPARATOR . 'target2');

        $unit = new BackupUnit('file-unit', $sourcePoint, [$target1, $target2]);

        $backuper = new Backuper([$unit], new UnitPreprocessor(new BackupPointsMapper()), new Constpb\Backuper\Worker\Worker(new Copier()));

        $backuper->backup();

        $this->assertDirectoryExists(__DIR__ . DIRECTORY_SEPARATOR . 'test-backuper' . DIRECTORY_SEPARATOR . 'target1');
        $this->assertFileExists(__DIR__ . DIRECTORY_SEPARATOR . 'test-backuper' . DIRECTORY_SEPARATOR . 'target1' . DIRECTORY_SEPARATOR . 'source' . DIRECTORY_SEPARATOR . 'file.txt');
        $this->assertDirectoryExists(__DIR__ . DIRECTORY_SEPARATOR . 'test-backuper' . DIRECTORY_SEPARATOR . 'target1'. DIRECTORY_SEPARATOR . 'source' . DIRECTORY_SEPARATOR . 'dir_1');
        $this->assertDirectoryExists(__DIR__ . DIRECTORY_SEPARATOR . 'test-backuper' . DIRECTORY_SEPARATOR . 'target1'. DIRECTORY_SEPARATOR . 'source' . DIRECTORY_SEPARATOR . 'dir_2');
        $this->assertFileExists(__DIR__ . DIRECTORY_SEPARATOR . 'test-backuper' . DIRECTORY_SEPARATOR . 'target1'. DIRECTORY_SEPARATOR . 'source' . DIRECTORY_SEPARATOR . 'dir_2' . DIRECTORY_SEPARATOR . 'file_2.txt');
        $this->assertFileExists(__DIR__ . DIRECTORY_SEPARATOR . 'test-backuper' . DIRECTORY_SEPARATOR . 'target1'. DIRECTORY_SEPARATOR . 'source' . DIRECTORY_SEPARATOR . 'dir_1' . DIRECTORY_SEPARATOR . 'file_1.txt');
        $this->assertDirectoryExists(__DIR__ . DIRECTORY_SEPARATOR . 'test-backuper' . DIRECTORY_SEPARATOR . 'target1'. DIRECTORY_SEPARATOR . 'source' . DIRECTORY_SEPARATOR . 'dir_1' . DIRECTORY_SEPARATOR . 'dir_1_1');
        $this->assertFileExists(__DIR__ . DIRECTORY_SEPARATOR . 'test-backuper' . DIRECTORY_SEPARATOR . 'target1'. DIRECTORY_SEPARATOR . 'source' . DIRECTORY_SEPARATOR . 'dir_1' . DIRECTORY_SEPARATOR . 'dir_1_1' . DIRECTORY_SEPARATOR . 'file_1_1.txt');

        $this->assertDirectoryExists(__DIR__ . DIRECTORY_SEPARATOR . 'test-backuper' . DIRECTORY_SEPARATOR . 'target2');
        $this->assertFileExists(__DIR__ . DIRECTORY_SEPARATOR . 'test-backuper' . DIRECTORY_SEPARATOR . 'target2' . DIRECTORY_SEPARATOR . 'source' . DIRECTORY_SEPARATOR . 'file.txt');
        $this->assertDirectoryExists(__DIR__ . DIRECTORY_SEPARATOR . 'test-backuper' . DIRECTORY_SEPARATOR . 'target2'. DIRECTORY_SEPARATOR . 'source' . DIRECTORY_SEPARATOR . 'dir_1');
        $this->assertDirectoryExists(__DIR__ . DIRECTORY_SEPARATOR . 'test-backuper' . DIRECTORY_SEPARATOR . 'target2'. DIRECTORY_SEPARATOR . 'source' . DIRECTORY_SEPARATOR . 'dir_2');
        $this->assertFileExists(__DIR__ . DIRECTORY_SEPARATOR . 'test-backuper' . DIRECTORY_SEPARATOR . 'target2'. DIRECTORY_SEPARATOR . 'source' . DIRECTORY_SEPARATOR . 'dir_2' . DIRECTORY_SEPARATOR . 'file_2.txt');
        $this->assertFileExists(__DIR__ . DIRECTORY_SEPARATOR . 'test-backuper' . DIRECTORY_SEPARATOR . 'target2'. DIRECTORY_SEPARATOR . 'source' . DIRECTORY_SEPARATOR . 'dir_1' . DIRECTORY_SEPARATOR . 'file_1.txt');
        $this->assertDirectoryExists(__DIR__ . DIRECTORY_SEPARATOR . 'test-backuper' . DIRECTORY_SEPARATOR . 'target2'. DIRECTORY_SEPARATOR . 'source' . DIRECTORY_SEPARATOR . 'dir_1' . DIRECTORY_SEPARATOR . 'dir_1_1');
        $this->assertFileExists(__DIR__ . DIRECTORY_SEPARATOR . 'test-backuper' . DIRECTORY_SEPARATOR . 'target2'. DIRECTORY_SEPARATOR . 'source' . DIRECTORY_SEPARATOR . 'dir_1' . DIRECTORY_SEPARATOR . 'dir_1_1' . DIRECTORY_SEPARATOR . 'file_1_1.txt');
    }

    public function tearDown(): void
    {
        rmdir(__DIR__ . DIRECTORY_SEPARATOR . 'test-backuper' . DIRECTORY_SEPARATOR . 'target1');
        rmdir(__DIR__ . DIRECTORY_SEPARATOR . 'test-backuper' . DIRECTORY_SEPARATOR . 'target2');
    }
}