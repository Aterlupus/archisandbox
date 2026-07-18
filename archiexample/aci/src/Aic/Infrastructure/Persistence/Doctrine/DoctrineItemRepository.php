<?php
declare(strict_types=1);

namespace Src\Aic\Infrastructure\Persistence\Doctrine;

use DateTime;
use Doctrine\DBAL\Connection;
use Src\Aic\Domain\Aggregate\Item\Item;
use Src\Aic\Domain\Repository\ItemRepositoryInterface;

readonly class DoctrineItemRepository implements ItemRepositoryInterface
{
    public function __construct(
        private Connection $connection,
    ) {}

    public function save(Item $item): void
    {
        $row = [
            'uuid' => $item->getUuid()->getValue(),
            'name' => $item->getName()->getValue(),
            'description' => $item->getDescription()->getValue(),
            'status' => $item->getStatus()->getValue(),
            'type' => $item->getType()->getValue(),
            'version' => $item->getVersion()->getValue(),
            'created_at' => $item->getCreatedAt()->getValue()->format('Y-m-d H:i:s'),
            'updated_at' => $item->getUpdatedAt()->getValue()?->format('Y-m-d H:i:s'),
        ];

        if ($item->getId()->getValue() > 0) {
            $this->connection->update('aci_items', $row, ['id' => $item->getId()->getValue()]);
            return;
        }

        $this->connection->insert('aci_items', $row);
    }

    public function findByUuid(string $uuid): ?Item
    {
        $row = $this->connection->fetchAssociative('SELECT * FROM aci_items WHERE uuid = :uuid', ['uuid' => $uuid]);

        return false === $row ? null : $this->hydrate($row);
    }

    public function delete(Item $item): void
    {
        $this->connection->delete('aci_items', ['uuid' => $item->getUuid()->getValue()]);
    }

    public function existsByUuid(string $uuid): bool
    {
        return (int) $this->connection->fetchOne(
            'SELECT COUNT(*) FROM aci_items WHERE uuid = :uuid',
            ['uuid' => $uuid],
        ) > 0;
    }

    public function isReferencedByCollection(string $itemUuid): bool
    {
        return (int) $this->connection->fetchOne(
            'SELECT COUNT(*) FROM aci_collection_items WHERE item_uuid = :item_uuid',
            ['item_uuid' => $itemUuid],
        ) > 0;
    }

    private function hydrate(array $row): Item
    {
        return Item::createFromPrimitives(
            (int) $row['id'],
            (string) $row['uuid'],
            (string) $row['name'],
            (string) $row['description'],
            (string) $row['status'],
            (string) $row['type'],
            (int) $row['version'],
            new DateTime((string) $row['created_at']),
            null !== $row['updated_at'] ? new DateTime((string) $row['updated_at']) : null,
        );
    }
}
