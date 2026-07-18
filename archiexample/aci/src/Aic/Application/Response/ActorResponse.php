<?php
declare(strict_types=1);

namespace Src\Aic\Application\Response;

use DateTime;
use JsonSerializable;
use Src\Aic\Domain\Aggregate\Actor\Actor;
use Src\Shared\Domain\Data\SystemSettingsMap;

readonly class ActorResponse implements JsonSerializable
{
    /**
     * @param string[] $roles
     */
    public function __construct(
        private string $uuid,
        private string $name,
        private string $description,
        private string $type,
        private array $roles,
        private int $version,
        private DateTime $createdAt,
        private ?DateTime $updatedAt,
    ) {}

    public static function createFromEntity(Actor $actor): self
    {
        return new self(
            $actor->getUuid()->getValue(),
            $actor->getName()->getValue(),
            $actor->getDescription()->getValue(),
            $actor->getType()->getValue(),
            $actor->getRoles()->getValue(),
            $actor->getVersion()->getValue(),
            $actor->getCreatedAt()->getValue(),
            $actor->getUpdatedAt()->getValue(),
        );
    }

    public function getUuid(): string
    {
        return $this->uuid;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getType(): string
    {
        return $this->type;
    }

    /**
     * @return string[]
     */
    public function getRoles(): array
    {
        return $this->roles;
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
            'name' => $this->getName(),
            'description' => $this->getDescription(),
            'type' => $this->getType(),
            'roles' => $this->getRoles(),
            'version' => $this->getVersion(),
            'createdAt' => $this->getCreatedAt()->format(SystemSettingsMap::DATETIME_FORMAT),
            'updatedAt' => $this->getUpdatedAt()?->format(SystemSettingsMap::DATETIME_FORMAT),
        ];
    }
}
