<?php
declare(strict_types=1);

namespace Src\Item\Domain\Aggregate;

use Src\Shared\Domain\Aggregate\AggregateEntityInterface;
use Src\Shared\Domain\Aggregate\AggregateObject\AbstractAggregateArrayObject;

class Item extends AbstractAggregateArrayObject implements AggregateEntityInterface
{
    public function __construct(
        private ItemId $id,
        private readonly ItemUuid $uuid,
        private ItemName $name,
        private ItemDescription $description,
        private ItemStatus $status,
        private ItemType $type,
        private ItemVersion $version,
        private readonly ItemCreatedAt $createdAt,
        private ItemUpdatedAt $updatedAt,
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

    public function update(
        ItemName $name,
        ItemDescription $description,
        ItemStatus $status,
        ItemType $type,
    ): self {
        $this->name = $name;
        $this->description = $description;
        $this->status = $status;
        $this->type = $type;
        $this->version = $this->version->increment();
        $this->updatedAt = ItemUpdatedAt::createNow();

        return $this;
    }

    public function amendStatus(ItemStatus $status): self
    {
        $this->status = $status;
        $this->version = $this->version->increment();
        $this->updatedAt = ItemUpdatedAt::createNow();

        return $this;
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
