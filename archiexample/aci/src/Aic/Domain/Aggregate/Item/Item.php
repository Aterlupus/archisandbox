<?php
declare(strict_types=1);

namespace Src\Aic\Domain\Aggregate\Item;

use DateTime;
use Src\Core\ValueParser;
use Src\Shared\Domain\Aggregate\AggregateEntityInterface;
use Src\Shared\Domain\Aggregate\AggregateObject\AbstractAggregateArrayObject;

class Item extends AbstractAggregateArrayObject implements AggregateEntityInterface
{
    public function __construct(
        private readonly ItemId $id,
        private readonly ItemUuid $uuid,
        private readonly ItemName $name,
        private readonly ItemDescription $description,
        private readonly ItemStatus $status,
        private readonly ItemType $type,
        private readonly ItemVersion $version,
        private readonly ItemCreatedAt $createdAt,
        private readonly ItemUpdatedAt $updatedAt,
    ) {}

    public static function create(
        ItemUuid $uuid,
        ItemName $name,
        ItemDescription $description,
        ItemStatus $status,
        ItemType $type,
    ): self {
        return new self(
            ItemId::createEmpty(),
            $uuid,
            $name,
            $description,
            $status,
            $type,
            ItemVersion::createInitial(),
            ItemCreatedAt::createNow(),
            ItemUpdatedAt::createEmpty(),
        );
    }

    public static function createFromPrimitives(
        int $id,
        string $uuid,
        string $name,
        string $description,
        string $status,
        string $type,
        int $version,
        DateTime $createdAt,
        ?DateTime $updatedAt,
    ): self {
        return new self(
            ItemId::create($id),
            ItemUuid::create($uuid),
            ItemName::create($name),
            ItemDescription::create($description),
            ItemStatus::create($status),
            ItemType::create($type),
            ItemVersion::create($version),
            ItemCreatedAt::create($createdAt),
            ItemUpdatedAt::create($updatedAt),
        );
    }

    public static function createFromArrayOfPrimitives(array $values): self
    {
        return self::createFromPrimitives(
            $values['id'],
            $values['uuid'] ?? ItemUuid::createEmpty()->getValue(),
            $values['name'] ?? ItemName::createEmpty()->getValue(),
            $values['description'] ?? ItemDescription::createEmpty()->getValue(),
            $values['status'] ?? ItemStatus::createEmpty()->getValue(),
            $values['type'] ?? ItemType::createEmpty()->getValue(),
            $values['version'] ?? ItemVersion::createInitial()->getValue(),
            ValueParser::dateTime($values['createdAt'] ?? null) ?? ItemCreatedAt::createEmpty()->getValue(),
            ValueParser::dateTime($values['updatedAt'] ?? null) ?? ItemUpdatedAt::createEmpty()->getValue(),
        );
    }

    public function update(
        ItemName $name,
        ItemDescription $description,
        ItemStatus $status,
        ItemType $type,
    ): self {
        return new self(
            $this->id,
            $this->uuid,
            $name,
            $description,
            $status,
            $type,
            $this->version->increment(),
            $this->createdAt,
            ItemUpdatedAt::createNow(),
        );
    }

    public function amendStatus(ItemStatus $status): self
    {
        return new self(
            $this->id,
            $this->uuid,
            $this->name,
            $this->description,
            $status,
            $this->type,
            $this->version->increment(),
            $this->createdAt,
            ItemUpdatedAt::createNow(),
        );
    }

    public function getId(): ItemId
    {
        return $this->id;
    }

    public function getUuid(): ItemUuid
    {
        return $this->uuid;
    }

    public function getName(): ItemName
    {
        return $this->name;
    }

    public function getDescription(): ItemDescription
    {
        return $this->description;
    }

    public function getStatus(): ItemStatus
    {
        return $this->status;
    }

    public function getType(): ItemType
    {
        return $this->type;
    }

    public function getVersion(): ItemVersion
    {
        return $this->version;
    }

    public function getCreatedAt(): ItemCreatedAt
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ItemUpdatedAt
    {
        return $this->updatedAt;
    }
}
