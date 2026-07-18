<?php
declare(strict_types=1);

namespace Src\Shared\Domain\Aggregate;

use JsonSerializable;
use Src\Core\Json\JsonParser;
use Src\Core\TypeInspector;
use Src\Shared\Domain\ValueObject\SerializableInterface;
use Stringable;

/**
 * @method static createFromArrayOfPrimitives(array $values): self
 */
abstract class AbstractAggregateObject implements JsonSerializable, SerializableInterface, Stringable
{
    use DomainEventAggregateTrait, ConstructorJsonSerializerTrait;

    /**
     * @return static
     */
    public static function createEmpty(): self
    {
        return static::createFromArrayOfPrimitives([]);
    }

    public static function createFromJsonString(?string $json): static
    {
        if (null !== $json) {
            return static::createFromArrayOfPrimitives(JsonParser::decode($json));
        } else {
            return static::createEmpty();
        }
    }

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
        return json_encode($this->jsonSerialize());
    }
}
