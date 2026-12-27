<?php

namespace Constpb\Backuper\Worker;

use Constpb\Backuper\Copier\CopierInterface;

class Worker implements WorkerInterface
{

    public function __construct(
        private readonly CopierInterface $copier,
    ) { }

    /**
     * @inheritDoc
     */
    public function doBackup(array $tasks): bool
    {
        foreach ($tasks as $task) {
            foreach ($task->getPointsMap() as $points) {
                $this->copier->copy($points[0], $points[1]);
            }
        }

        return true;
    }
}