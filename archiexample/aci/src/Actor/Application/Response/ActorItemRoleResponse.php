<?php
declare(strict_types=1);

namespace Src\Actor\Application\Response;

use DateTime;
use JsonSerializable;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRole;
use Src\Shared\Domain\Data\SystemSettingsMap;

readonly class ActorItemRoleResponse implements JsonSerializable
{
    public function __construct(
        private string $uuid,
        private string $actorUuid,
        private string $itemUuid,
        private string $role,
        private int $version,
        private DateTime $createdAt,
        private ?DateTime $updatedAt,
    ) {}

    public static function createFromEntity(ActorItemRole $actorItemRole): self
    {
        return new self(
            $actorItemRole->getUuid()->getValue(),
            $actorItemRole->getActorUuid()->getValue(),
            $actorItemRole->getItemUuid()->getValue(),
            $actorItemRole->getRole()->getValue(),
            $actorItemRole->getVersion()->getValue(),
            $actorItemRole->getCreatedAt()->getValue(),
            $actorItemRole->getUpdatedAt()->getValue(),
        );
    }

    public function getUuid(): string
    {
        return $this->uuid;
    }

    public function getActorUuid(): string
    {
        return $this->actorUuid;
    }

    public function getItemUuid(): string
    {
        return $this->itemUuid;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    public function getCreatedAt(): DateTime
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?DateTime
    {
        return $this->updatedAt;
    }

    public function jsonSerialize(): array
    {
        return [
            'uuid' => $this->getUuid(),
            'actorUuid' => $this->getActorUuid(),
            'itemUuid' => $this->getItemUuid(),
            'role' => $this->getRole(),
            'version' => $this->getVersion(),
            'createdAt' => $this->getCreatedAt()->format(SystemSettingsMap::DATETIME_FORMAT),
            'updatedAt' => $this->getUpdatedAt()?->format(SystemSettingsMap::DATETIME_FORMAT),
        ];
    }
}
