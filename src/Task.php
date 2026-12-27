<?php

namespace Constpb\Backuper;

use Constpb\Backuper\BackupPoint\BackupPoint;

readonly class Task
{

    /**
     * @param array{
     *     0: BackupPoint,
     *     1: BackupPoint
     * } $pointsMap
     */
    public function __construct(
        private string $unitName,
        private array $pointsMap
    ){ }

    public function getUnitName(): string
    {
        return $this->unitName;
    }

    public function getPointsMap(): array
    {
        return $this->pointsMap;
    }
}