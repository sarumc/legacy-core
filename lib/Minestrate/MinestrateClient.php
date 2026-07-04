<?php

declare(strict_types=1);

namespace Minestrate;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\RequestOptions;
use Minestrate\Exceptions\AuthenticationException;
use Minestrate\Exceptions\MinestrateException;
use Minestrate\Exceptions\RateLimitException;
use Minestrate\Exceptions\ServerNotFoundException;
use Minestrate\Exceptions\ValidationException;
use Minestrate\Models\Health;
use Minestrate\Models\Server;
use Minestrate\Models\ServerHealth;
use Minestrate\Models\ServerList;
use Minestrate\ValueObjects\CreateServerOptions;
use Minestrate\ValueObjects\ListServersOptions;
use Psr\Http\Message\ResponseInterface;

class MinestrateClient implements ClientInterface
{
    private Client $httpClient;

    public function __construct(
        private string $baseUrl,
        private ?string $accessToken = null,
        ?Client $httpClient = null,
    ) {
        if ($httpClient !== null) {
            /** @var array<string, mixed> $config */
            $config = $httpClient->getConfig();
            $config['http_errors'] = false;
            $this->httpClient = new Client($config);
        } else {
            $this->httpClient = new Client([
                'base_uri' => rtrim($this->baseUrl, '/') . '/',
                'timeout' => 30.0,
                'http_errors' => false,
            ]);
        }
    }

    public function setAccessToken(string $token): void
    {
        $this->accessToken = $token;
    }

    public function getHealth(): Health
    {
        $data = $this->request('GET', 'health');
        /* @phpstan-ignore argument.type */
        return Health::fromArray($data);
    }

    public function listServers(?ListServersOptions $options = null): ServerList
    {
        $query = $options?->toQueryParams() ?? [];
        $data = $this->request('GET', $this->apiPath('servers'), [
            RequestOptions::QUERY => $query,
        ]);
        /* @phpstan-ignore argument.type */
        return ServerList::fromArray($data);
    }

    public function getServer(string $id): Server
    {
        $data = $this->request('GET', $this->apiPath("servers/$id"));
        /* @phpstan-ignore argument.type */
        return Server::fromArray($data);
    }

    public function getServerHealth(string $id): ServerHealth
    {
        $data = $this->request('GET', $this->apiPath("servers/$id/health"));
        /* @phpstan-ignore argument.type */
        return ServerHealth::fromArray($data);
    }

    public function createServer(CreateServerOptions $options): Server
    {
        $data = $this->request('POST', $this->apiPath('servers'), [
            RequestOptions::JSON => $options->toArray(),
        ]);
        /* @phpstan-ignore argument.type */
        return Server::fromArray($data);
    }

    public function deleteServer(string $id): void
    {
        $this->request('DELETE', $this->apiPath("servers/$id"));
    }

    public function recordHeartbeat(string $id): void
    {
        $this->request('POST', $this->apiPath("servers/$id/heartbeat"));
    }

    public function extendServerTtl(string $id): void
    {
        $this->request('POST', $this->apiPath("servers/$id/extend"));
    }

    public function adminBackup(): string
    {
        return $this->requestRaw('GET', $this->apiPath('admin/backup'));
    }

    public function adminRestore(string $data): void
    {
        $this->request('POST', $this->apiPath('admin/restore'), [
            RequestOptions::BODY => $data,
            RequestOptions::HEADERS => ['Content-Type' => 'application/octet-stream'],
        ]);
    }

    private function apiPath(string $path): string
    {
        return '/v1/' . ltrim($path, '/');
    }

    /**
     * @param array<string, mixed> $options
     * @return array<string, mixed>
     * @throws MinestrateException
     */
    private function request(string $method, string $path, array $options = []): array
    {
        $response = $this->send($method, $path, $options);
        return $this->decodeResponse($response);
    }

    /**
     * @param array<string, mixed> $options
     * @throws MinestrateException
     */
    private function requestRaw(string $method, string $path, array $options = []): string
    {
        $response = $this->send($method, $path, $options);
        return (string) $response->getBody();
    }

    /**
     * @param array<string, mixed> $options
     * @throws MinestrateException
     */
    private function send(string $method, string $path, array $options = []): ResponseInterface
    {
        if ($this->accessToken) {
            if (!isset($options[RequestOptions::HEADERS])) {
                $options[RequestOptions::HEADERS] = [];
            }
            /** @var array<string, string> $headers */
            $headers = &$options[RequestOptions::HEADERS];
            $headers['Authorization'] = "Bearer {$this->accessToken}";
        }

        try {
            $response = $this->httpClient->request($method, $path, $options);
        } catch (GuzzleException $e) {
            throw new MinestrateException($e->getMessage(), (int) $e->getCode(), $e);
        }

        if ($response->getStatusCode() >= 400) {
            throw $this->handleException($response);
        }

        return $response;
    }

    /**
     * @return array<string, mixed>
     */
    private function decodeResponse(ResponseInterface $response): array
    {
        $body = (string) $response->getBody();
        if ($body === '') {
            return [];
        }

        $result = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($result)) {
            throw new MinestrateException('Expected a JSON object, got ' . gettype($result));
        }
        /** @var array<string, mixed> $result */
        return $result;
    }

    private function handleException(ResponseInterface $response): MinestrateException
    {
        $statusCode = $response->getStatusCode();
        $message = (string) $response->getBody();

        return match ($statusCode) {
            400 => new ValidationException($message, $statusCode),
            401, 403 => new AuthenticationException($message, $statusCode),
            404 => new ServerNotFoundException($message, $statusCode),
            429 => new RateLimitException($message, $statusCode),
            default => new MinestrateException($message, $statusCode),
        };
    }
}
