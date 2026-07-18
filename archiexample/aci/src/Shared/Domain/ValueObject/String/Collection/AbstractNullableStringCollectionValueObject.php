<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject\String\Collection;

use Countable;
use Src\Core\StringParser;
use Src\Shared\Domain\ValueObject\CollectionValueObjectTrait;
use Src\Shared\Domain\ValueObject\NullableValueObjectTrait;
use Src\Shared\Domain\ValueObject\SerializableInterface;

abstract readonly class AbstractNullableStringCollectionValueObject implements SerializableInterface, Countable
{
    use CollectionValueObjectTrait,
        NullableValueObjectTrait;

    private ?array $value;

    public function __construct(?array $value)
    {
        StringParser::assertAreStrings($value ?? []);
        $this->value = null !== $value ? array_values($value) : null;
    }

    public static function create(?array $value = []): static
    {
        return new static($value);
    }

    public static function createNew(): static
    {
        return self::createEmpty();
    }

    public function getValue(): ?array
    {
        return $this->value;
    }

    public function getSerializableValue(): ?array
    {
        return $this->getValue();
    }
}
