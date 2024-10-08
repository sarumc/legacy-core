<?php

declare(strict_types = 1);

namespace saru\core\network\docker\mapping;

class PortMapping
{
    private int $portOnHost;
    private int $portOnDocker;

    private string $protocol;

    public function __construct(int $portOnHost, int $portOnDocker, string $protocol)
    {
        $this->portOnHost = $portOnHost;
        $this->portOnDocker = $portOnDocker;

        $this->protocol = $protocol;
    }

    public function getPortOnHost(): int
    {
        return $this->portOnHost;
    }

    public function getPortOnDocker(): int
    {
        return $this->portOnDocker;
    }

    public function getProtocol(): string
    {
        return $this->protocol;
    }

    public function __toString(): string
    {
        return "-p {$this->portOnHost}:{$this->portOnDocker}/{$this->protocol}";
    }
}