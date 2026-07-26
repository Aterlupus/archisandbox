<?php
declare(strict_types=1);

namespace Src\Collection\Application\Response;

use DateTime;
use JsonSerializable;
use Src\Collection\Domain\Aggregate\Collection;
use Src\Shared\Domain\Data\SystemSettingsMap;

readonly class CollectionResponse implements JsonSerializable
{
    /**
     * @param string[] $itemUuids
     */
    public function __construct(
        private string $uuid,
        private string $name,
        private string $description,
        private array $itemUuids,
        private int $version,
        private DateTime $createdAt,
        private ?DateTime $updatedAt,
    ) {}

    public static function createFromEntity(Collection $collection): self
    {
        return new self(
            $collection->getUuid()->getValue(),
            $collection->getName()->getValue(),
            $collection->getDescription()->getValue(),
            $collection->getItemUuids()->getValue(),
            $collection->getVersion()->getValue(),
            $collection->getCreatedAt()->getValue(),
            $collection->getUpdatedAt()->getValue(),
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

    /**
     * @return string[]
     */
    public function getItemUuids(): array
    {
        return $this->itemUuids;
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
            'itemUuids' => $this->getItemUuids(),
            'version' => $this->getVersion(),
            'createdAt' => $this->getCreatedAt()->format(SystemSettingsMap::DATETIME_FORMAT),
            'updatedAt' => $this->getUpdatedAt()?->format(SystemSettingsMap::DATETIME_FORMAT),
        ];
    }
}
