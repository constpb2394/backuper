<?php

namespace Constpb\Backuper;

use Constpb\Backuper\Exception\BackuperException;
use Constpb\Backuper\Exception\PreprocessingException;
use Constpb\Backuper\Service\UnitPreprocessorInterface;
use Constpb\Backuper\Worker\WorkerInterface;

readonly class Backuper implements BackuperInterface
{


    /**
     * @param BackupUnit[] $units
     */
    public function __construct(
        private array $units,
        private UnitPreprocessorInterface $unitPreprocessor,
        private WorkerInterface $worker,
    ) {
    }

    public function backup(): bool
    {
        $tasks = [];
        foreach ($this->units as $unit) {
            try {
                $tasks[] = $this->unitPreprocessor->preprocess($unit);
            } catch (PreprocessingException $exception) {
                // Log exception

                throw new BackuperException($exception->getMessage(), $exception->getCode(), $exception);
            }
        }

        $this->worker->doBackup($tasks);

        return true;
    }
}