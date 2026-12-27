<?php

namespace Constpb\Backuper\Service;

use Constpb\Backuper\BackupPoint\BackupPoint;
use Constpb\Backuper\Exception\HandlerException;
use Constpb\Backuper\PointHandler\BackupPointHandlerInterface;

interface BackupPointsMapperInterface
{
    /**
     * @param BackupPoint[] $targets
     *
     * @return array<BackupPoint>
     *
     * @throws HandlerException
     */
    public function map(BackupPoint $sourcePoint, array $targets, BackupPointHandlerInterface $handler, int $recCounter = 0): array;
}