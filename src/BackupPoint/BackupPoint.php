<?php

namespace Constpb\Backuper\BackupPoint;

abstract class BackupPoint
{
    private string $basename;

    public function __construct(
        private string $uri,
    ) {
        $this->basename = basename($this->uri);
    }

    public function getUri(): string {
        return $this->uri;
    }

    public function setUri(string $uri): self
    {
        $this->uri = $uri;

        return $this;
    }

    public function getBasename(): string {
        return $this->basename;
    }
}