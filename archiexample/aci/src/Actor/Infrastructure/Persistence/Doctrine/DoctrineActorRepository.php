<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Persistence\Doctrine;

use DateTime;
use Doctrine\DBAL\Connection;
use Src\Actor\Domain\Aggregate\Actor;
use Src\Actor\Domain\Repository\ActorRepositoryInterface;

readonly class DoctrineActorRepository implements ActorRepositoryInterface
{
    public function __construct(
        private Connection $connection,
    ) {}

    public function save(Actor $actor): void
    {
        $row = [
            'uuid' => $actor->getUuid()->getValue(),
            'name' => $actor->getName()->getValue(),
            'description' => $actor->getDescription()->getValue(),
            'type' => $actor->getType()->getValue(),
            'roles' => json_encode($actor->getRoles()->getValue(), JSON_THROW_ON_ERROR),
            'version' => $actor->getVersion()->getValue(),
            'created_at' => $actor->getCreatedAt()->getValue()->format('Y-m-d H:i:s'),
            'updated_at' => $actor->getUpdatedAt()->getValue()?->format('Y-m-d H:i:s'),
        ];

        if ($actor->getId()->getValue() > 0) {
            $this->connection->update('aci_actors', $row, ['id' => $actor->getId()->getValue()]);
            return;
        }

        $this->connection->insert('aci_actors', $row);
    }

    public function findByUuid(string $uuid): ?Actor
    {
        $row = $this->connection->fetchAssociative('SELECT * FROM aci_actors WHERE uuid = :uuid', ['uuid' => $uuid]);

        return false === $row ? null : $this->hydrate($row);
    }

    public function delete(Actor $actor): void
    {
        $this->connection->delete('aci_actors', ['uuid' => $actor->getUuid()->getValue()]);
    }

    public function existsByUuid(string $uuid): bool
    {
        return (int) $this->connection->fetchOne(
            'SELECT COUNT(*) FROM aci_actors WHERE uuid = :uuid',
            ['uuid' => $uuid],
        ) > 0;
    }

    public function hasItemRoleAssignments(string $actorUuid): bool
    {
        return (int) $this->connection->fetchOne(
            'SELECT COUNT(*) FROM aci_actor_item_roles WHERE actor_uuid = :actor_uuid',
            ['actor_uuid' => $actorUuid],
        ) > 0;
    }

    private function hydrate(array $row): Actor
    {
        return Actor::createFromPrimitives(
            (int) $row['id'],
            (string) $row['uuid'],
            (string) $row['name'],
            (string) $row['description'],
            (string) $row['type'],
            json_decode((string) $row['roles'], true, 512, JSON_THROW_ON_ERROR),
            (int) $row['version'],
            new DateTime((string) $row['created_at']),
            null !== $row['updated_at'] ? new DateTime((string) $row['updated_at']) : null,
        );
    }
}
