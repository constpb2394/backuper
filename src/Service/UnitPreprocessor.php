<?php

namespace Constpb\Backuper\Service;

use Constpb\Backuper\BackupUnit;
use Constpb\Backuper\Exception\HandlerException;
use Constpb\Backuper\Exception\PreprocessingException;
use Constpb\Backuper\HandlerPool\BackupPointHandlersPool;
use Constpb\Backuper\Task;

class UnitPreprocessor implements UnitPreprocessorInterface
{

    private BackupPointHandlersPool $handlersPool;

    public function __construct(
        private readonly BackupPointsMapperInterface $mapper,

    ) {
        $this->handlersPool = BackupPointHandlersPool::getInstance();
    }

    /**
     * @inheritDoc
     */
    public function preProcess(BackupUnit $unit): Task
    {
        $source = $unit->getSource();
        $handler = $this->handlersPool->getHandler($source);

        try {
            $pointsMap = $this->mapper->map($source, $unit->getTargets(), $handler);
        } catch (HandlerException $exception) {
            // log unit failure

            throw new PreprocessingException($exception->getMessage(), $exception->getCode(), $exception);
        }

        return new Task($unit->getName(), $pointsMap);
    }
}