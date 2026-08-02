<?php
declare(strict_types=1);

namespace Src\Actor\Domain\Aggregate;

use DateTime;
use Src\Core\ValueParser;
use Src\Shared\Domain\Aggregate\AggregateEntityInterface;
use Src\Shared\Domain\Aggregate\AggregateObject\AbstractAggregateArrayObject;

class Actor extends AbstractAggregateArrayObject implements AggregateEntityInterface
{
    public function __construct(
        private ActorId $id,
        private ActorUuid $uuid,
        private ActorName $name,
        private ActorDescription $description,
        private ActorType $type,
        private ActorRoles $roles,
        private ActorVersion $version,
        private ActorCreatedAt $createdAt,
        private ActorUpdatedAt $updatedAt,
    ) {}

    public static function create(
        ActorUuid $uuid,
        ActorName $name,
        ActorDescription $description,
        ActorType $type,
        ActorRoles $roles,
    ): self {
        return new self(
            ActorId::createEmpty(),
            $uuid,
            $name,
            $description,
            $type,
            $roles,
            ActorVersion::createInitial(),
            ActorCreatedAt::createNow(),
            ActorUpdatedAt::createEmpty(),
        );
    }

    public static function createFromPrimitives(
        int $id,
        string $uuid,
        string $name,
        string $description,
        string $type,
        array $roles,
        int $version,
        DateTime $createdAt,
        ?DateTime $updatedAt,
    ): self {
        return new self(
            ActorId::create($id),
            ActorUuid::create($uuid),
            ActorName::create($name),
            ActorDescription::create($description),
            ActorType::create($type),
            ActorRoles::create($roles),
            ActorVersion::create($version),
            ActorCreatedAt::create($createdAt),
            ActorUpdatedAt::create($updatedAt),
        );
    }

    public static function createFromArrayOfPrimitives(array $values): self
    {
        return self::createFromPrimitives(
            $values['id'],
            $values['uuid'] ?? ActorUuid::createEmpty()->getValue(),
            $values['name'] ?? ActorName::createEmpty()->getValue(),
            $values['description'] ?? ActorDescription::createEmpty()->getValue(),
            $values['type'] ?? ActorType::createEmpty()->getValue(),
            $values['roles'] ?? ActorRoles::createEmpty()->getValue(),
            $values['version'] ?? ActorVersion::createInitial()->getValue(),
            ValueParser::dateTime($values['createdAt'] ?? null) ?? ActorCreatedAt::createEmpty()->getValue(),
            ValueParser::dateTime($values['updatedAt'] ?? null) ?? ActorUpdatedAt::createEmpty()->getValue(),
        );
    }

    public function update(
        ActorName $name,
        ActorDescription $description,
        ActorType $type,
        ActorRoles $roles,
    ): self {
        $this->name = $name;
        $this->description = $description;
        $this->type = $type;
        $this->roles = $roles;
        $this->version = $this->version->increment();
        $this->updatedAt = ActorUpdatedAt::createNow();

        return $this;
    }

    public function amendRoles(ActorRoles $roles): self
    {
        $this->roles = $roles;
        $this->version = $this->version->increment();
        $this->updatedAt = ActorUpdatedAt::createNow();

        return $this;
    }

    public function bumpVersion(): self
    {
        $this->version = $this->version->increment();
        $this->updatedAt = ActorUpdatedAt::createNow();

        return $this;
    }

    public function getId(): ActorId
    {
        return $this->id;
    }

    public function getUuid(): ActorUuid
    {
        return $this->uuid;
    }

    public function getName(): ActorName
    {
        return $this->name;
    }

    public function getDescription(): ActorDescription
    {
        return $this->description;
    }

    public function getType(): ActorType
    {
        return $this->type;
    }

    public function getRoles(): ActorRoles
    {
        return $this->roles;
    }

    public function getVersion(): ActorVersion
    {
        return $this->version;
    }

    public function getCreatedAt(): ActorCreatedAt
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ActorUpdatedAt
    {
        return $this->updatedAt;
    }
}
