<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject\String;

use JsonSerializable;
use Src\Shared\Domain\ValueObject\ScalarValueObjectTrait;
use Stringable;

abstract readonly class AbstractStringValueObject implements StringValueObjectInterface, Stringable, JsonSerializable
{
    use ScalarValueObjectTrait;

    public function __construct(
        protected string $value
    ) {}

    protected static function getEmptyValue(): string
    {
        return '';
    }

    public static function create(string $string): static
    {
        return new static($string);
    }

    public static function createMany(array $strings): array
    {
        return array_map(
            fn(string $string) => self::create($string),
            $strings
        );
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function getSerializableValue(): string
    {
        return $this->getValue();
    }

    public function jsonSerialize(): string
    {
        return $this->getSerializableValue();
    }

    public function __toString(): string
    {
        return $this->getValue();
    }
}
