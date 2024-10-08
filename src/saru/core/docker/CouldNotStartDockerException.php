<?php

declare(strict_types = 1);

namespace saru\core\docker;

use Exception;
use saru\core\docker\container\DockerContainer;

class CouldNotStartDockerException extends Exception
{
    public static function processFailed(DockerContainer $container, Process $process): static
    {
        return new static("Could not start docker container for image {$container->image}`. Process output: `{$process->getErrorOutput()}`");
    }
}