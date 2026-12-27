<?php

namespace Constpb\Backuper\BackupPoint;

abstract class BackupPoint
{
    public function __construct(
        private string $uri,
    ) { }

    public function getUri(): string {
        return $this->uri;
    }

    public function setUri(string $uri): self
    {
        $this->uri = $uri;

        return $this;
    }
}