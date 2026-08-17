<?php
declare(strict_types=1);

namespace Src\Shared\Domain\Aggregate;

use JsonSerializable;
use Src\Core\TypeInspector;
use Src\Shared\Domain\ValueObject\SerializableInterface;
use Stringable;

abstract class AbstractAggregateObject implements JsonSerializable, SerializableInterface, Stringable
{
    use DomainEventAggregateTrait, ConstructorJsonSerializerTrait;

    public static function getEntityName(): string
    {
        return TypeInspector::getShortClassName(static::class);
    }

    public function getPropertyByName(string $property): mixed
    {
        $getter = sprintf('get%s', ucfirst($property));

        return $this->$getter();
    }

    public function getPropertyValueByName(string $property): mixed
    {
        return $this->getPropertyByName($property)->getValue();
    }

    public function jsonSerialize(): array
    {
        return $this->jsonSerializeConstructorProperties();
    }

    public function __toString(): string
    {
        return (string) json_encode($this->jsonSerialize());
    }
}
