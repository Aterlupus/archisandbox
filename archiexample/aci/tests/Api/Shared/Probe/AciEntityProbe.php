<?php

declare(strict_types=1);

namespace App\Tests\Api\Shared\Probe;

use App\Tests\Api\Framework\Probe\EntityProbeInterface;

use Doctrine\DBAL\Connection;
use InvalidArgumentException;
use Src\Actor\Domain\Aggregate\Actor;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRole;
use Src\Collection\Domain\Aggregate\Collection;
use Src\Item\Domain\Aggregate\Item;
use Src\Actor\Domain\Repository\ActorItemRoleRepositoryInterface;
use Src\Actor\Domain\Repository\ActorRepositoryInterface;
use Src\Collection\Domain\Repository\CollectionRepositoryInterface;
use Src\Item\Domain\Repository\ItemRepositoryInterface;

final readonly class AciEntityProbe implements EntityProbeInterface
{
    /** @var array<class-string, string> */
    private const TABLE_MAP = [
        Item::class => 'aci_items',
        Collection::class => 'aci_collections',
        Actor::class => 'aci_actors',
        ActorItemRole::class => 'aci_actor_item_roles',
    ];

    public function __construct(
        private Connection $connection,
        private ItemRepositoryInterface $itemRepository,
        private CollectionRepositoryInterface $collectionRepository,
        private ActorRepositoryInterface $actorRepository,
        private ActorItemRoleRepositoryInterface $actorItemRoleRepository,
    ) {
    }

    public function refresh(): void
    {
    }

    public function findBy(string $entityClass, array $criteria = []): array
    {
        $table = $this->resolveTable($entityClass);
        $queryBuilder = $this->connection->createQueryBuilder()
            ->select('*')
            ->from($table);

        foreach ($criteria as $field => $value) {
            $queryBuilder->andWhere(sprintf('%s = :%s', $this->toColumn($field), $field))
                ->setParameter($field, $value);
        }

        $rows = $queryBuilder->fetchAllAssociative();

        return array_map(fn(array $row): object => $this->hydrate($entityClass, $row), $rows);
    }

    public function count(string $entityClass, array $criteria = []): int
    {
        $table = $this->resolveTable($entityClass);
        $queryBuilder = $this->connection->createQueryBuilder()
            ->select('COUNT(*)')
            ->from($table);

        foreach ($criteria as $field => $value) {
            $queryBuilder->andWhere(sprintf('%s = :%s', $this->toColumn($field), $field))
                ->setParameter($field, $value);
        }

        return (int) $queryBuilder->fetchOne();
    }

    public function findOneByUuid(string $entityClass, string $uuid): ?object
    {
        return match ($entityClass) {
            Item::class => $this->itemRepository->findByUuid($uuid),
            Collection::class => $this->collectionRepository->findByUuid($uuid),
            Actor::class => $this->actorRepository->findByUuid($uuid),
            ActorItemRole::class => $this->findActorItemRoleByUuid($uuid),
            default => throw new InvalidArgumentException(sprintf('Unsupported entity class "%s".', $entityClass)),
        };
    }

    public function findByActorAndItem(string $actorUuid, string $itemUuid): ?ActorItemRole
    {
        return $this->actorItemRoleRepository->findByActorAndItem($actorUuid, $itemUuid);
    }

    private function findActorItemRoleByUuid(string $uuid): ?ActorItemRole
    {
        $row = $this->connection->fetchAssociative(
            'SELECT * FROM aci_actor_item_roles WHERE uuid = :uuid',
            ['uuid' => $uuid],
        );

        return false === $row ? null : $this->hydrate(ActorItemRole::class, $row);
    }

    /**
     * @param class-string $entityClass
     */
    private function resolveTable(string $entityClass): string
    {
        if (!isset(self::TABLE_MAP[$entityClass])) {
            throw new InvalidArgumentException(sprintf('Unsupported entity class "%s".', $entityClass));
        }

        return self::TABLE_MAP[$entityClass];
    }

    private function toColumn(string $field): string
    {
        return strtolower(preg_replace('/([a-z])([A-Z])/', '$1_$2', $field) ?? $field);
    }

    /**
     * @param class-string $entityClass
     */
    private function hydrate(string $entityClass, array $row): object
    {
        return match ($entityClass) {
            Item::class => Item::createFromPrimitives(
                (int) $row['id'],
                (string) $row['uuid'],
                (string) $row['name'],
                (string) $row['description'],
                (string) $row['status'],
                (string) $row['type'],
                (int) $row['version'],
                new \DateTime((string) $row['created_at']),
                null !== $row['updated_at'] ? new \DateTime((string) $row['updated_at']) : null,
            ),
            Collection::class => $this->collectionRepository->findByUuid((string) $row['uuid'])
                ?? throw new InvalidArgumentException('Collection not found after fetch.'),
            Actor::class => Actor::createFromPrimitives(
                (int) $row['id'],
                (string) $row['uuid'],
                (string) $row['name'],
                (string) $row['description'],
                (string) $row['type'],
                json_decode((string) $row['roles'], true, 512, JSON_THROW_ON_ERROR),
                (int) $row['version'],
                new \DateTime((string) $row['created_at']),
                null !== $row['updated_at'] ? new \DateTime((string) $row['updated_at']) : null,
            ),
            ActorItemRole::class => ActorItemRole::createFromPrimitives(
                (int) $row['id'],
                (string) $row['uuid'],
                (string) $row['actor_uuid'],
                (string) $row['item_uuid'],
                (string) $row['role'],
                (int) $row['version'],
                new \DateTime((string) $row['created_at']),
                null !== $row['updated_at'] ? new \DateTime((string) $row['updated_at']) : null,
            ),
            default => throw new InvalidArgumentException(sprintf('Unsupported entity class "%s".', $entityClass)),
        };
    }
}
