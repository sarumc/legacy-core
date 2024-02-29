<?php

declare(strict_types=1);

namespace hoku\core\database\base;

use pocketmine\utils\AssumptionFailedError;
use pocketmine\utils\Utils;
use Spatie\Docker\DockerContainer;
use Spatie\Docker\DockerContainerInstance;
use Spatie\Docker\Exceptions\CouldNotStartDockerContainer;

final class Docker {
    /** @var DockerContainerInstance[] */
    public array $instances = [];

    public function createDocker(string $dockerName, string $dockerImage, string $protocol, int $port, array $dataVolumes = [], ?\Closure $addEnvironmentFunc = null) : DockerContainerInstance {
        if(isset($this->instances[$dockerName])) {
            throw new \InvalidArgumentException("Docker name with {$dockerName} is already running");
        }

        $container = DockerContainer::create($dockerImage);
        $container->daemonize(true)->name($dockerName)->mapPort($port, $protocol)->stopOnDestruct(true);

        if($addEnvironmentFunc != null) {
            Utils::validateCallableSignature(function(DockerContainer $container) : void{ }, $addEnvironmentFunc);
            ($addEnvironmentFunc)($container);
        }

        foreach($dataVolumes as $volume) {
            $container->setVolume($volume[0], $volume[1]);
        }

        try {
            $instance = $container->start();
        } catch(CouldNotStartDockerContainer $exception) {
            throw new AssumptionFailedError("Docker start must not failed", 0, $exception);
        }

        return $this->instances[$dockerName] = $instance;
    }

    public function stopDocker(DockerContainerInstance $instance) : void {
        $instance->stop();
        unset($this->instances[$instance->getName()]);
    }

    public function getDockerByName(string $name) : ?DockerContainerInstance {
        return $this->instances[$name] ?? null;
    }
}