<?php
declare(strict_types=1);

namespace Src\Core\Map;

use Src\Core\Map\Exception\InvalidMapKeyException;
use Src\Core\Map\Exception\UnallowedMapKeyException;
use Webmozart\Assert\Assert;

abstract class AbstractMap implements MapInterface
{
    private static array $mapValues;


    abstract protected static function loadAllValues(): array;

    public static function getAllValues(): array
    {
        if (false === isset(self::$mapValues[static::class])) {
            self::$mapValues[static::class] = static::loadAllValues();
        }

        return self::$mapValues[static::class];
    }

    public static function getValues(): array
    {
        return array_values(static::getAllValues());
    }

    public static function hasValue($value): bool
    {
        return in_array($value, self::getValues());
    }

    /**
     * @throws InvalidMapKeyException
     */
    protected static function isOneOf($value, $mapValues): bool
    {
        self::assertHasValue($value);
        return in_array($value, $mapValues);
    }

    /**
     * @throws InvalidMapKeyException
     * @throws UnallowedMapKeyException
     */
    protected static function assertIsOneOf($value, $mapValues): void
    {
        if (false === self::isOneOf($value, $mapValues)) {
            self::throwUnallowedMapKeyException($value);
        }
    }

    protected static function getInvalidKeyExceptionClass(): string
    {
        return InvalidMapKeyException::class;
    }

    /**
     * @throws InvalidMapKeyException
     */
    protected static function throwInvalidMapKeyException($value): never
    {
        throw static::getInvalidMapKeyException($value);
    }

    public static function getInvalidMapKeyException($value): InvalidMapKeyException
    {
        $exceptionClass = static::getInvalidKeyExceptionClass();
        self::assertIsExceptionClassSubclassOf($exceptionClass, InvalidMapKeyException::class);
        return new $exceptionClass(static::class, $value);
    }

    protected static function getUnallowedMapKeyExceptionClass(): string
    {
        return UnallowedMapKeyException::class;
    }

    /**
     * @throws UnallowedMapKeyException
     */
    protected static function throwUnallowedMapKeyException($value): void
    {
        throw static::getUnallowedMapKeyException($value);
    }

    public static function getUnallowedMapKeyException($value): UnallowedMapKeyException
    {
        $exceptionClass = static::getUnallowedMapKeyExceptionClass();
        self::assertIsExceptionClassSubclassOf($exceptionClass, UnallowedMapKeyException::class);
        return new $exceptionClass($value);
    }

    private static function assertIsExceptionClassSubclassOf(string $actualClass, string $expectedSubclass): void
    {
        Assert::true(is_a($actualClass, $expectedSubclass, true));
    }

    /**
     * @throws InvalidMapKeyException
     */
    public static function assertHasValue($value): void
    {
        if (false === self::hasValue($value)) {
            static::throwInvalidMapKeyException($value);
        }
    }

    /**
     * @throws InvalidMapKeyException
     */
    public static function assertHasValues(iterable $values): void
    {
        foreach ($values as $value) {
            static::assertHasValue($value);
        }
    }

    public static function count(): int
    {
        return count(static::getValues());
    }
}
