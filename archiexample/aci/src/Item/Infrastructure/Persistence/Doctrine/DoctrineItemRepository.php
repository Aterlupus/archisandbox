<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Persistence\Doctrine;

use Doctrine\ORM\EntityManagerInterface;
use Src\Item\Domain\Aggregate\Item;
use Src\Item\Domain\Repository\ItemRepositoryInterface;

readonly class DoctrineItemRepository implements ItemRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(Item $item): void
    {
        $this->entityManager->persist($item);
        $this->entityManager->flush();
    }

    public function findByUuid(string $uuid): ?Item
    {
        return $this->entityManager->getRepository(Item::class)->findOneBy(['uuid' => $uuid]);
    }

    public function delete(Item $item): void
    {
        $this->entityManager->remove($item);
        $this->entityManager->flush();
    }

    public function existsByUuid(string $uuid): bool
    {
        return null !== $this->findByUuid($uuid);
    }

    public function isReferencedByCollection(string $itemUuid): bool
    {
        return (int) $this->entityManager->getConnection()->fetchOne(
            'SELECT COUNT(*) FROM aci_collections WHERE item_uuids::jsonb @> CAST(:item_uuid_json AS jsonb)',
            ['item_uuid_json' => json_encode($itemUuid, JSON_THROW_ON_ERROR)],
        ) > 0;
    }
}
