<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework;

use App\Tests\Api\Framework\Arrange\Mother\AbstractMother;
use App\Tests\Api\Framework\Concerns\InteractsWithEntityProbe;
use App\Tests\Api\Framework\Concerns\InteractsWithResponseAssertions;
use App\Tests\Api\Framework\Persistence\RepositoryEntityPersister;
use Doctrine\DBAL\Connection;
use Src\Actor\Domain\Repository\ActorItemRoleRepositoryInterface;
use Src\Actor\Domain\Repository\ActorRepositoryInterface;
use Src\Collection\Domain\Repository\CollectionRepositoryInterface;
use Src\Item\Domain\Repository\ItemRepositoryInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;

abstract class ApiTestCase extends WebTestCase
{
    use InteractsWithEntityProbe;
    use InteractsWithResponseAssertions;

    private static bool $mothersConfigured = false;

    protected function setUp(): void
    {
        parent::setUp();

        self::ensureKernelShutdown();
        static::createClient();

        if (!self::$mothersConfigured) {
            $container = static::getContainer();

            AbstractMother::setEntityPersister(new RepositoryEntityPersister(
                $container->get(ItemRepositoryInterface::class),
                $container->get(CollectionRepositoryInterface::class),
                $container->get(ActorRepositoryInterface::class),
                $container->get(ActorItemRoleRepositoryInterface::class),
            ));
            self::$mothersConfigured = true;
        }

        $this->configureEntityProbe(static::getContainer()->get(Connection::class));
        $this->truncateAciTables();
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

    private function truncateAciTables(): void
    {
        $connection = static::getContainer()->get(Connection::class);
        $databaseName = (string) $connection->getDatabase();

        if (!str_ends_with($databaseName, '_test')) {
            throw new \RuntimeException(sprintf(
                'Refusing to truncate database "%s" because it does not end with "_test".',
                $databaseName,
            ));
        }

        $connection->executeStatement('SET FOREIGN_KEY_CHECKS=0');

        foreach ([
            'aci_actor_item_roles',
            'aci_collection_items',
            'aci_actors',
            'aci_collections',
            'aci_items',
        ] as $tableName) {
            $connection->executeStatement(sprintf('TRUNCATE TABLE %s', $tableName));
        }

        $connection->executeStatement('SET FOREIGN_KEY_CHECKS=1');
    }
}
