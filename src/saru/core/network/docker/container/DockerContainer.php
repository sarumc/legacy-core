<?php

declare(strict_types = 1);

namespace saru\core\network\docker\container;

use saru\core\docker\container\Macroable;
use saru\core\docker\container\Process;
use saru\core\network\docker\CouldNotStartDockerException;
use saru\core\network\docker\mapping\EnvironmentMapping;
use saru\core\network\docker\mapping\LabelMapping;
use saru\core\network\docker\mapping\PortMapping;
use saru\core\network\docker\mapping\VolumeMapping;

class DockerContainer
{
    use Macroable;

    public string $image = '';
    public string $name = '';

    public bool $daemonize = true;

    /** @var PortMapping[] */
    public array $portMappings = [];

    /** @var EnvironmentMapping[] */
    public array $environmentMappings = [];

    /** @var VolumeMapping[] */
    public array $volumeMappings = [];

    /** @var LabelMapping[] */
    public array $labelMappings = [];

    public bool $cleanUpAfterExit = true;
    public bool $stopOnDestruct = false;

    public function __construct(string $image, string $name = '')
    {
        $this->image = $image;
        $this->name = $name;
    }

    public static function create(...$args): self
    {
        return new static(...$args);
    }

    public function image(string $image): self
    {
        $this->image = $image;
        return $this;
    }

    public function name(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function daemonize(bool $daemonize = true): self
    {
        $this->daemonize = $daemonize;
        return $this;
    }

    public function doNotDaemonize(): self
    {
        $this->daemonize = false;
        return $this;
    }

    public function cleanUpAfterExit(bool $cleanUpAfterExit): self
    {
        $this->cleanUpAfterExit = $cleanUpAfterExit;
        return $this;
    }

    public function doNotCleanUpAfterExit(): self
    {
        $this->cleanUpAfterExit = false;
        return $this;
    }

    public function mapPort(int $portOnHost, int $portOnDocker, string $protocol): self
    {
        $this->portMappings[] = new PortMapping($portOnHost, $portOnDocker, $protocol);
        return $this;
    }

    public function setEnvironmentVariable(string $envName, string $envValue): self
    {
        $this->environmentMappings[] = new EnvironmentMapping($envName, $envValue);
        return $this;
    }

    public function setVolume(string $pathOnHost, string $pathOnDocker): self
    {
        $this->volumeMappings[] = new VolumeMapping($pathOnHost, $pathOnDocker);
        return $this;
    }

    public function setLabel(string $labelName, string $labelValue): self
    {
        $this->labelMappings[] = new LabelMapping($labelName, $labelValue);
        return $this;
    }

    public function stopOnDestruct(bool $stopOnDestruct = true): self
    {
        $this->stopOnDestruct = $stopOnDestruct;
        return $this;
    }

    public function getStartCommand(): string
    {
        return "docker run {$this->getExtraOptions()} {$this->image}";
    }

    /**
     * @throws CouldNotStartDockerException
     */
    public function start(): DockerContainerInstance
    {
        $command = $this->getStartCommand();

        $process = Process::fromShellCommandline($command);

        $process->run();

        if (!$process->isSuccessful()) {
            throw CouldNotStartDockerException::processFailed($this, $process);
        }

        $dockerIdentifier = $process->getOutput();
        return new DockerContainerInstance(
            $this,
            $dockerIdentifier,
            $this->name,
        );
    }

    protected function getExtraOptions(): string
    {
        $extraOptions = [];

        if (count($this->portMappings)) {
            $extraOptions[] = implode(' ', $this->portMappings);
        }

        if (count($this->environmentMappings)) {
            $extraOptions[] = implode(' ', $this->environmentMappings);
        }

        if (count($this->volumeMappings)) {
            $extraOptions[] = implode(' ', $this->volumeMappings);
        }

        if (count($this->labelMappings)) {
            $extraOptions[] = implode(' ', $this->labelMappings);
        }

        if ($this->name !== '') {
            $extraOptions[] = "--name \"{$this->name}\"";
        }

        if ($this->daemonize) {
            $extraOptions[] = '-d';
            $extraOptions[] = '-t';
        }

        if ($this->cleanUpAfterExit) {
            $extraOptions[] = '--rm';
        }

        return implode(' ', $extraOptions);
    }
}