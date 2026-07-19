<?php
declare(strict_types=1);

namespace Src\Aci\Application\Response;

use DateTime;
use JsonSerializable;
use Src\Aci\Domain\Aggregate\Item\Item;
use Src\Shared\Domain\Data\SystemSettingsMap;

readonly class ItemResponse implements JsonSerializable
{
    public function __construct(
        private string $uuid,
        private string $name,
        private string $description,
        private string $status,
        private string $type,
        private int $version,
        private DateTime $createdAt,
        private ?DateTime $updatedAt,
    ) {}

    public static function createFromEntity(Item $item): self
    {
        return new self(
            $item->getUuid()->getValue(),
            $item->getName()->getValue(),
            $item->getDescription()->getValue(),
            $item->getStatus()->getValue(),
            $item->getType()->getValue(),
            $item->getVersion()->getValue(),
            $item->getCreatedAt()->getValue(),
            $item->getUpdatedAt()->getValue(),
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

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getType(): string
    {
        return $this->type;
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
            'status' => $this->getStatus(),
            'type' => $this->getType(),
            'version' => $this->getVersion(),
            'createdAt' => $this->getCreatedAt()->format(SystemSettingsMap::DATETIME_FORMAT),
            'updatedAt' => $this->getUpdatedAt()?->format(SystemSettingsMap::DATETIME_FORMAT),
        ];
    }
}
