<?php
declare(strict_types=1);

namespace Src\Actor\Domain\Aggregate\ActorItemRole;

use Src\Shared\Domain\Aggregate\AggregateObject\AbstractAggregateArrayObject;

class ActorItemRole extends AbstractAggregateArrayObject
{
    public function __construct(
        private ActorItemRoleId $id,
        private readonly ActorItemRoleUuid $uuid,
        private readonly ActorItemRoleActorUuid $actorUuid,
        private readonly ActorItemRoleItemUuid $itemUuid,
        private ActorItemRoleRole $role,
        private ActorItemRoleVersion $version,
        private readonly ActorItemRoleCreatedAt $createdAt,
        private ActorItemRoleUpdatedAt $updatedAt,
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

    public function update(ActorItemRoleRole $role): self
    {
        $this->role = $role;
        $this->version = $this->version->increment();
        $this->updatedAt = ActorItemRoleUpdatedAt::createNow();

        return $this;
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
