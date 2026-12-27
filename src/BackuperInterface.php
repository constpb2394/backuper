<?php

namespace Constpb\Backuper;

use Constpb\Backuper\Exception\BackuperException;

interface BackuperInterface
{
    /**
     * @throws BackuperException
     */
    public function backup(): bool;
}