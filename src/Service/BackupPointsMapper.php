<?php

namespace Constpb\Backuper\Service;

use Constpb\Backuper\BackupPoint\BackupPoint;
use Constpb\Backuper\Exception\HandlerException;
use Constpb\Backuper\HandlerPool\BackupPointHandlersPoolInterface;
use Constpb\Backuper\PointHandler\BackupPointHandlerInterface;

class BackupPointsMapper implements BackupPointsMapperInterface
{
    /**
     * @inheritDoc
     */
    public function map(BackupPoint $sourcePoint, array $targets, BackupPointHandlerInterface $handler, int $recCounter = 0): array
    {
        $points = [];

        if ($handler->isDir($sourcePoint)) {
            $p = $handler->getDirContent($sourcePoint);

            foreach ($p as $item) {
                $points = array_merge($points, $this->map($item, $targets, $handler, $recCounter + 1));
            }
        } else {
            $root = explode(DIRECTORY_SEPARATOR, $sourcePoint->getUri());

            $str = '';
            for ($i = count($root) - $recCounter - 1; $i < count($root); $i++) {
                $str .= DIRECTORY_SEPARATOR . $root[$i];
            }

            foreach ($targets as $target) {
                $clone = clone $target;
                $clone->setUri($target->getUri() . $str);
                $points[] = [$sourcePoint, $clone];
            }
        }

        return $points;
    }
}