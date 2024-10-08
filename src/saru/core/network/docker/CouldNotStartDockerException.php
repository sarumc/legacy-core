<?php

declare(strict_types = 1);

namespace saru\core\network\docker;

use Exception;
use saru\core\docker\Process;
use saru\core\network\docker\container\DockerContainer;

class CouldNotStartDockerException extends Exception
{
    public static function processFailed(DockerContainer $container, Process $process): static
    {
        return new static("Could not start docker container for image {$container->image}`. Process output: `{$process->getErrorOutput()}`");
    }
}