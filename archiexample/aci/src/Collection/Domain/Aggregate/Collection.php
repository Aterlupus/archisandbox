<?php
declare(strict_types=1);

namespace Src\Collection\Domain\Aggregate;

use DateTime;
use Src\Core\ValueParser;
use Src\Shared\Domain\Aggregate\AggregateEntityInterface;
use Src\Shared\Domain\Aggregate\AggregateObject\AbstractAggregateArrayObject;

class Collection extends AbstractAggregateArrayObject implements AggregateEntityInterface
{
    public function __construct(
        private CollectionId $id,
        private CollectionUuid $uuid,
        private CollectionName $name,
        private CollectionDescription $description,
        private CollectionItemUuids $itemUuids,
        private CollectionVersion $version,
        private CollectionCreatedAt $createdAt,
        private CollectionUpdatedAt $updatedAt,
    ) {}

    public static function create(
        CollectionUuid $uuid,
        CollectionName $name,
        CollectionDescription $description,
    ): self {
        return new self(
            CollectionId::createEmpty(),
            $uuid,
            $name,
            $description,
            CollectionItemUuids::createEmpty(),
            CollectionVersion::createInitial(),
            CollectionCreatedAt::createNow(),
            CollectionUpdatedAt::createEmpty(),
        );
    }

    public static function createFromPrimitives(
        int $id,
        string $uuid,
        string $name,
        string $description,
        array $itemUuids,
        int $version,
        DateTime $createdAt,
        ?DateTime $updatedAt,
    ): self {
        return new self(
            CollectionId::create($id),
            CollectionUuid::create($uuid),
            CollectionName::create($name),
            CollectionDescription::create($description),
            CollectionItemUuids::create($itemUuids),
            CollectionVersion::create($version),
            CollectionCreatedAt::create($createdAt),
            CollectionUpdatedAt::create($updatedAt),
        );
    }

    public static function createFromArrayOfPrimitives(array $values): self
    {
        return self::createFromPrimitives(
            $values['id'],
            $values['uuid'] ?? CollectionUuid::createEmpty()->getValue(),
            $values['name'] ?? CollectionName::createEmpty()->getValue(),
            $values['description'] ?? CollectionDescription::createEmpty()->getValue(),
            $values['itemUuids'] ?? CollectionItemUuids::createEmpty()->getValue(),
            $values['version'] ?? CollectionVersion::createInitial()->getValue(),
            ValueParser::dateTime($values['createdAt'] ?? null) ?? CollectionCreatedAt::createEmpty()->getValue(),
            ValueParser::dateTime($values['updatedAt'] ?? null) ?? CollectionUpdatedAt::createEmpty()->getValue(),
        );
    }

    public function update(
        CollectionName $name,
        CollectionDescription $description,
    ): self {
        $this->name = $name;
        $this->description = $description;
        $this->version = $this->version->increment();
        $this->updatedAt = CollectionUpdatedAt::createNow();

        return $this;
    }

    public function addItem(string $itemUuid): self
    {
        $this->itemUuids = $this->itemUuids->withAdded($itemUuid);
        $this->version = $this->version->increment();
        $this->updatedAt = CollectionUpdatedAt::createNow();

        return $this;
    }

    public function removeItem(string $itemUuid): self
    {
        $this->itemUuids = $this->itemUuids->withRemoved($itemUuid);
        $this->version = $this->version->increment();
        $this->updatedAt = CollectionUpdatedAt::createNow();

        return $this;
    }

    public function getId(): CollectionId
    {
        return $this->id;
    }

    public function getUuid(): CollectionUuid
    {
        return $this->uuid;
    }

    public function getName(): CollectionName
    {
        return $this->name;
    }

    public function getDescription(): CollectionDescription
    {
        return $this->description;
    }

    public function getItemUuids(): CollectionItemUuids
    {
        return $this->itemUuids;
    }

    public function getVersion(): CollectionVersion
    {
        return $this->version;
    }

    public function getCreatedAt(): CollectionCreatedAt
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): CollectionUpdatedAt
    {
        return $this->updatedAt;
    }
}
