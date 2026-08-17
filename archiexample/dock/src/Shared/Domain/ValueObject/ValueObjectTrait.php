<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject;

trait ValueObjectTrait
{
    abstract protected static function getEmptyValue(): mixed;

    abstract public function equals(self $valueObject): bool;

    public static function createEmpty(): static
    {
        return self::create(static::getEmptyValue());
    }

    public function isEmpty(): bool
    {
        return $this->equals(self::createEmpty());
    }

    public function isNotEmpty(): bool
    {
        return false === $this->isEmpty();
    }

    public function notEquals(self $valueObject): bool
    {
        return false === $this->equals($valueObject);
    }

    public static function isNullable(): bool
    {
        return in_array(NullableValueObjectTrait::class, class_uses_recursive(static::class));
    }

    public static function isNotNullable(): bool
    {
        return false === static::isNullable();
    }
}

