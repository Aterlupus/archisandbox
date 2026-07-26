<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework;

use App\Tests\Api\Framework\Concerns\InteractsWithEntityProbe;
use App\Tests\Api\Framework\Concerns\InteractsWithResponseAssertions;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

abstract class ApiTestCase extends WebTestCase
{
    use InteractsWithEntityProbe;
    use InteractsWithResponseAssertions;

    protected function setUp(): void
    {
        parent::setUp();

        self::ensureKernelShutdown();
        static::createClient();
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $apiClientClass
     *
     * @return T
     */
    protected function getApiClient(string $apiClientClass): object
    {
        return new $apiClientClass($this);
    }

    public function findEntityByUuid(string $class, string $uuid): ?object
    {
        $entityProbe = $this->getEntityProbe();
        $entityProbe->refresh();

        return $entityProbe->findOneByUuid($class, $uuid);
    }

    public function getEntitiesCount(string $class, array $criteria = []): int
    {
        $entityProbe = $this->getEntityProbe();
        $entityProbe->refresh();

        return $entityProbe->count($class, $criteria);
    }

    public function getHttpClient(): KernelBrowser
    {
        $client = static::getClient();

        if (null === $client) {
            throw new \RuntimeException('KernelBrowser is not initialized. Call createClient() first.');
        }

        return $client;
    }

    /**
     * @param array<string, mixed> $payload
     * @param array<string, string> $headers
     */
    public function callApi(string $method, string $uri, array $payload = [], array $headers = []): Act\ApiResult
    {
        return (new Act\HttpApiTunnel())->exchange(
            $this,
            $method,
            $uri,
            $payload,
            $this->normalizeHeaders($headers),
        );
    }

    public static function getService(string $class): object
    {
        return static::getContainer()->get($class);
    }

    /**
     * @param array<string, string> $headers
     *
     * @return array<string, string>
     */
    private function normalizeHeaders(array $headers): array
    {
        $normalized = [];

        foreach ($headers as $name => $value) {
            $normalized[sprintf('HTTP_%s', strtoupper(str_replace('-', '_', $name)))] = $value;
        }

        return $normalized;
    }
}
