<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Persistence\Doctrine;

use DateTime;
use Doctrine\DBAL\Connection;
use Src\Collection\Domain\Aggregate\Collection;
use Src\Collection\Domain\Repository\CollectionRepositoryInterface;

readonly class DoctrineCollectionRepository implements CollectionRepositoryInterface
{
    public function __construct(
        private Connection $connection,
    ) {}

    public function save(Collection $collection): void
    {
        $row = [
            'uuid' => $collection->getUuid()->getValue(),
            'name' => $collection->getName()->getValue(),
            'description' => $collection->getDescription()->getValue(),
            'version' => $collection->getVersion()->getValue(),
            'created_at' => $collection->getCreatedAt()->getValue()->format('Y-m-d H:i:s'),
            'updated_at' => $collection->getUpdatedAt()->getValue()?->format('Y-m-d H:i:s'),
        ];

        $this->connection->beginTransaction();
        try {
            if ($collection->getId()->getValue() > 0) {
                $this->connection->update('aci_collections', $row, ['id' => $collection->getId()->getValue()]);
            } else {
                $this->connection->insert('aci_collections', $row);
            }

            $this->connection->delete('aci_collection_items', ['collection_uuid' => $collection->getUuid()->getValue()]);
            foreach ($collection->getItemUuids()->getValue() as $itemUuid) {
                $this->connection->insert('aci_collection_items', [
                    'collection_uuid' => $collection->getUuid()->getValue(),
                    'item_uuid' => $itemUuid,
                ]);
            }

            $this->connection->commit();
        } catch (\Throwable $exception) {
            $this->connection->rollBack();
            throw $exception;
        }
    }

    public function findByUuid(string $uuid): ?Collection
    {
        $row = $this->connection->fetchAssociative('SELECT * FROM aci_collections WHERE uuid = :uuid', ['uuid' => $uuid]);

        return false === $row ? null : $this->hydrate($row);
    }

    public function delete(Collection $collection): void
    {
        $this->connection->beginTransaction();
        try {
            $this->connection->delete('aci_collection_items', ['collection_uuid' => $collection->getUuid()->getValue()]);
            $this->connection->delete('aci_collections', ['uuid' => $collection->getUuid()->getValue()]);
            $this->connection->commit();
        } catch (\Throwable $exception) {
            $this->connection->rollBack();
            throw $exception;
        }
    }

    public function existsByUuid(string $uuid): bool
    {
        return (int) $this->connection->fetchOne(
            'SELECT COUNT(*) FROM aci_collections WHERE uuid = :uuid',
            ['uuid' => $uuid],
        ) > 0;
    }

    private function hydrate(array $row): Collection
    {
        $itemUuids = $this->connection->fetchFirstColumn(
            'SELECT item_uuid FROM aci_collection_items WHERE collection_uuid = :uuid ORDER BY id ASC',
            ['uuid' => $row['uuid']],
        );

        return Collection::createFromPrimitives(
            (int) $row['id'],
            (string) $row['uuid'],
            (string) $row['name'],
            (string) $row['description'],
            array_map('strval', $itemUuids),
            (int) $row['version'],
            new DateTime((string) $row['created_at']),
            null !== $row['updated_at'] ? new DateTime((string) $row['updated_at']) : null,
        );
    }
}
