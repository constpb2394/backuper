<?php

namespace Constpb\Backuper\Service;

use Constpb\Backuper\BackupPoint\BackupPoint;
use Constpb\Backuper\BackupUnit;
use Constpb\Backuper\Exception\PreprocessingException;
use Constpb\Backuper\Task;

interface UnitPreprocessorInterface
{
    /**
     * @throws PreprocessingException
     *
     */
    public function preProcess(BackupUnit $unit): Task;
}