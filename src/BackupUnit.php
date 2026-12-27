<?php

namespace Constpb\Backuper;

use Constpb\Backuper\BackupPoint\BackupPoint;

readonly class BackupUnit
{
    /**
     * @param BackupPoint[] $targets
     */
    public function __construct(
        private string      $name,
        private BackupPoint $source,
        private array       $targets,
    ) {

    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getSource(): BackupPoint
    {
        return $this->source;
    }

    /**
     * @return BackupPoint[]
     */
    public function getTargets(): array
    {
        return $this->targets;
    }
}