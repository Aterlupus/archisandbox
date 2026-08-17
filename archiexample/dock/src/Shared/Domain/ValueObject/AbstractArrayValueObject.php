<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject;

abstract readonly class AbstractArrayValueObject implements SerializableInterface, \Stringable
{
    use ScalarValueObjectTrait;

    public function __construct(
        protected array $value
    ) {}

    protected static function getEmptyValue(): array
    {
        return [];
    }

    public static function create(array $array): static
    {
        return new static($array);
    }

    public function getValue(): array
    {
        return $this->value;
    }

    public function getSerializableValue(): array
    {
        return $this->getValue();
    }

    public function __toString(): string
    {
        return (string) json_encode($this->getValue());
    }
}
