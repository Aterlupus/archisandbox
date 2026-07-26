<?php

declare(strict_types=1);

namespace App\Tests\Api\Shared;

use App\Tests\Api\Framework\ApiTestCase;
use App\Tests\Api\Framework\Arrange\Mother\AbstractMother;
use App\Tests\Api\Shared\Persistence\AciRepositoryEntityPersister;
use App\Tests\Api\Shared\Probe\AciEntityProbe;
use Doctrine\DBAL\Connection;
use Src\Actor\Domain\Repository\ActorItemRoleRepositoryInterface;
use Src\Actor\Domain\Repository\ActorRepositoryInterface;
use Src\Collection\Domain\Repository\CollectionRepositoryInterface;
use Src\Item\Domain\Repository\ItemRepositoryInterface;

abstract class SharedTestCase extends ApiTestCase
{
    private static bool $mothersConfigured = false;

    protected function setUp(): void
    {
        parent::setUp();

        $container = static::getContainer();
        $connection = $container->get(Connection::class);

        if (!self::$mothersConfigured) {
            AbstractMother::setEntityPersister(new AciRepositoryEntityPersister(
                $container->get(ItemRepositoryInterface::class),
                $container->get(CollectionRepositoryInterface::class),
                $container->get(ActorRepositoryInterface::class),
                $container->get(ActorItemRoleRepositoryInterface::class),
            ));
            self::$mothersConfigured = true;
        }

        $this->configureEntityProbe(new AciEntityProbe(
            $connection,
            $container->get(ItemRepositoryInterface::class),
            $container->get(CollectionRepositoryInterface::class),
            $container->get(ActorRepositoryInterface::class),
            $container->get(ActorItemRoleRepositoryInterface::class),
        ));
        $this->truncateAciTables($connection);
    }

    private function truncateAciTables(Connection $connection): void
    {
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
