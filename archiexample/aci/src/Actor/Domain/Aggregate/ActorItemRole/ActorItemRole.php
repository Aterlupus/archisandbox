<?php
declare(strict_types=1);

namespace Src\Actor\Domain\Aggregate\ActorItemRole;

use DateTime;
use Src\Core\ValueParser;
use Src\Shared\Domain\Aggregate\AggregateObject\AbstractAggregateArrayObject;

class ActorItemRole extends AbstractAggregateArrayObject
{
    public function __construct(
        private readonly ActorItemRoleId $id,
        private readonly ActorItemRoleUuid $uuid,
        private readonly ActorItemRoleActorUuid $actorUuid,
        private readonly ActorItemRoleItemUuid $itemUuid,
        private readonly ActorItemRoleRole $role,
        private readonly ActorItemRoleVersion $version,
        private readonly ActorItemRoleCreatedAt $createdAt,
        private readonly ActorItemRoleUpdatedAt $updatedAt,
    ) {}

    public static function create(
        ActorItemRoleUuid $uuid,
        ActorItemRoleActorUuid $actorUuid,
        ActorItemRoleItemUuid $itemUuid,
        ActorItemRoleRole $role,
    ): self {
        return new self(
            ActorItemRoleId::createEmpty(),
            $uuid,
            $actorUuid,
            $itemUuid,
            $role,
            ActorItemRoleVersion::createInitial(),
            ActorItemRoleCreatedAt::createNow(),
            ActorItemRoleUpdatedAt::createEmpty(),
        );
    }

    public static function createFromPrimitives(
        int $id,
        string $uuid,
        string $actorUuid,
        string $itemUuid,
        string $role,
        int $version,
        DateTime $createdAt,
        ?DateTime $updatedAt,
    ): self {
        return new self(
            ActorItemRoleId::create($id),
            ActorItemRoleUuid::create($uuid),
            ActorItemRoleActorUuid::create($actorUuid),
            ActorItemRoleItemUuid::create($itemUuid),
            ActorItemRoleRole::create($role),
            ActorItemRoleVersion::create($version),
            ActorItemRoleCreatedAt::create($createdAt),
            ActorItemRoleUpdatedAt::create($updatedAt),
        );
    }

    public static function createFromArrayOfPrimitives(array $values): self
    {
        return self::createFromPrimitives(
            $values['id'],
            $values['uuid'] ?? ActorItemRoleUuid::createEmpty()->getValue(),
            $values['actorUuid'] ?? ActorItemRoleActorUuid::createEmpty()->getValue(),
            $values['itemUuid'] ?? ActorItemRoleItemUuid::createEmpty()->getValue(),
            $values['role'] ?? ActorItemRoleRole::createEmpty()->getValue(),
            $values['version'] ?? ActorItemRoleVersion::createInitial()->getValue(),
            ValueParser::dateTime($values['createdAt'] ?? null) ?? ActorItemRoleCreatedAt::createEmpty()->getValue(),
            ValueParser::dateTime($values['updatedAt'] ?? null) ?? ActorItemRoleUpdatedAt::createEmpty()->getValue(),
        );
    }

    public function update(ActorItemRoleRole $role): self
    {
        return new self(
            $this->id,
            $this->uuid,
            $this->actorUuid,
            $this->itemUuid,
            $role,
            $this->version->increment(),
            $this->createdAt,
            ActorItemRoleUpdatedAt::createNow(),
        );
    }

    public function getId(): ActorItemRoleId
    {
        return $this->id;
    }

    public function getUuid(): ActorItemRoleUuid
    {
        return $this->uuid;
    }

    public function getActorUuid(): ActorItemRoleActorUuid
    {
        return $this->actorUuid;
    }

    public function getItemUuid(): ActorItemRoleItemUuid
    {
        return $this->itemUuid;
    }

    public function getRole(): ActorItemRoleRole
    {
        return $this->role;
    }

    public function getVersion(): ActorItemRoleVersion
    {
        return $this->version;
    }

    public function getCreatedAt(): ActorItemRoleCreatedAt
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ActorItemRoleUpdatedAt
    {
        return $this->updatedAt;
    }
}
