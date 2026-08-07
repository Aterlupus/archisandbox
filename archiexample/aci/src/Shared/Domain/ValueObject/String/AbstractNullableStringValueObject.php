<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject\String;

use Src\Shared\Domain\ValueObject\NullableValueObjectTrait;
use Src\Shared\Domain\ValueObject\ScalarValueObjectTrait;

abstract readonly class AbstractNullableStringValueObject implements StringValueObjectInterface, \Stringable
{
    use ScalarValueObjectTrait,
        NullableValueObjectTrait;

    public function __construct(
        protected ?string $value
    ) {}

    public static function create(?string $string): static
    {
        return new static($string);
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function getSerializableValue(): ?string
    {
        return $this->getValue();
    }

    public function __toString(): string
    {
        return $this->getValue() ?? '';
    }
}
