<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject;

use InvalidArgumentException;
use Src\Shared\Domain\ValueObject\Exception\ValueNotAvailableException;

trait EnumeratedValueObjectTrait
{
    abstract protected static function getAvailableValues(): array;

    abstract public static function isNotNullable(): bool;

    private static function assertValuesAreAvailable(array $values): void
    {
        foreach ($values as $value) {
            self::assertValueIsAvailable($value);
        }
    }

    private static function assertValueIsAvailable(mixed $value): void
    {
        if (
            (null !== $value || static::isNotNullable()) &&
            false === in_array($value, static::getAvailableValues())
        ) {
            throw static::getValueNotAvailableException($value);
        }
    }

    protected static function getValueNotAvailableException(mixed $value): InvalidArgumentException
    {
        throw new ValueNotAvailableException($value, static::getAvailableValues());
    }
}
