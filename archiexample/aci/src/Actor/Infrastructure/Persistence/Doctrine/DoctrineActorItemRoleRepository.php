<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Persistence\Doctrine;

use DateTime;
use Doctrine\DBAL\Connection;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRole;
use Src\Actor\Domain\Repository\ActorItemRoleRepositoryInterface;

readonly class DoctrineActorItemRoleRepository implements ActorItemRoleRepositoryInterface
{
    public function __construct(
        private Connection $connection,
    ) {}

    public function save(ActorItemRole $actorItemRole): void
    {
        $row = [
            'uuid' => $actorItemRole->getUuid()->getValue(),
            'actor_uuid' => $actorItemRole->getActorUuid()->getValue(),
            'item_uuid' => $actorItemRole->getItemUuid()->getValue(),
            'role' => $actorItemRole->getRole()->getValue(),
            'version' => $actorItemRole->getVersion()->getValue(),
            'created_at' => $actorItemRole->getCreatedAt()->getValue()->format('Y-m-d H:i:s'),
            'updated_at' => $actorItemRole->getUpdatedAt()->getValue()?->format('Y-m-d H:i:s'),
        ];

        if ($actorItemRole->getId()->getValue() > 0) {
            $this->connection->update('aci_actor_item_roles', $row, ['id' => $actorItemRole->getId()->getValue()]);
            return;
        }

        $this->connection->insert('aci_actor_item_roles', $row);
    }

    public function findByActorAndItem(string $actorUuid, string $itemUuid): ?ActorItemRole
    {
        $row = $this->connection->fetchAssociative(
            'SELECT * FROM aci_actor_item_roles WHERE actor_uuid = :actor_uuid AND item_uuid = :item_uuid',
            ['actor_uuid' => $actorUuid, 'item_uuid' => $itemUuid],
        );

        return false === $row ? null : $this->hydrate($row);
    }

    public function delete(ActorItemRole $actorItemRole): void
    {
        $this->connection->delete('aci_actor_item_roles', ['uuid' => $actorItemRole->getUuid()->getValue()]);
    }

    public function deleteByActorAndItem(string $actorUuid, string $itemUuid): void
    {
        $this->connection->delete(
            'aci_actor_item_roles',
            ['actor_uuid' => $actorUuid, 'item_uuid' => $itemUuid],
        );
    }

    private function hydrate(array $row): ActorItemRole
    {
        return ActorItemRole::createFromPrimitives(
            (int) $row['id'],
            (string) $row['uuid'],
            (string) $row['actor_uuid'],
            (string) $row['item_uuid'],
            (string) $row['role'],
            (int) $row['version'],
            new DateTime((string) $row['created_at']),
            null !== $row['updated_at'] ? new DateTime((string) $row['updated_at']) : null,
        );
    }
}
