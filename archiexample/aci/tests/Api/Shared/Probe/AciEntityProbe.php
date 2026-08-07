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
    private const array TABLE_MAP = [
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
        return match ($entityClass) {
            Item::class, Collection::class, Actor::class, ActorItemRole::class => $this->findViaConnection($entityClass, $criteria),
            default => throw new InvalidArgumentException(sprintf('Unsupported entity class "%s".', $entityClass)),
        };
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
        $rows = $this->findViaConnection(ActorItemRole::class, ['uuid' => $uuid]);

        return $rows[0] ?? null;
    }

    /**
     * @param class-string $entityClass
     * @return list<object>
     */
    private function findViaConnection(string $entityClass, array $criteria): array
    {
        $results = [];
        if (Item::class === $entityClass && isset($criteria['uuid'])) {
            $item = $this->itemRepository->findByUuid((string) $criteria['uuid']);

            return null === $item ? [] : [$item];
        }
        if (Collection::class === $entityClass && isset($criteria['uuid'])) {
            $collection = $this->collectionRepository->findByUuid((string) $criteria['uuid']);

            return null === $collection ? [] : [$collection];
        }
        if (Actor::class === $entityClass && isset($criteria['uuid'])) {
            $actor = $this->actorRepository->findByUuid((string) $criteria['uuid']);

            return null === $actor ? [] : [$actor];
        }

        $table = $this->resolveTable($entityClass);
        $queryBuilder = $this->connection->createQueryBuilder()
            ->select('*')
            ->from($table);

        foreach ($criteria as $field => $value) {
            $queryBuilder->andWhere(sprintf('%s = :%s', $this->toColumn($field), $field))
                ->setParameter($field, $value);
        }

        foreach ($queryBuilder->fetchAllAssociative() as $row) {
            $entity = match ($entityClass) {
                Item::class => $this->itemRepository->findByUuid((string) $row['uuid']),
                Collection::class => $this->collectionRepository->findByUuid((string) $row['uuid']),
                Actor::class => $this->actorRepository->findByUuid((string) $row['uuid']),
                ActorItemRole::class => $this->actorItemRoleRepository->findByActorAndItem(
                    (string) $row['actor_uuid'],
                    (string) $row['item_uuid'],
                ),
                default => null,
            };
            if (null !== $entity) {
                $results[] = $entity;
            }
        }

        return $results;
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
}
