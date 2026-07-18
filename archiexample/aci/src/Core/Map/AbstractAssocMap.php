<?php
declare(strict_types=1);

namespace Src\Core\Map;

use Src\Core\Map\Exception\InvalidMapKeyException;
use InvalidArgumentException;
use ReflectionClass;
use ReflectionClassConstant;
use RuntimeException;

abstract class AbstractAssocMap extends AbstractMap
{
    protected static function loadAllValues(): array
    {
        $reflection = new ReflectionClass(static::class);
        $constantsReflections = self::filterPublicConstants($reflection->getReflectionConstants());

        if (1 !== count($constantsReflections)) {
            throw new InvalidArgumentException(sprintf('Class %s must have single constant that holds the Map, or implement override getAllValues method', self::class));
        }

        return end($constantsReflections)->getValue();
    }

    private static function filterPublicConstants(array $constantsReflections): array
    {
        return array_filter(
            $constantsReflections,
            function (ReflectionClassConstant $constantsReflection) {
                return false === $constantsReflection->isPrivate();
            }
        );
    }

    /**
     * @throws InvalidMapKeyException
     */
    public static function getValue($key)
    {
        static::assertHasKey($key);
        return static::getAllValues()[$key];
    }

    /**
     * @throws InvalidMapKeyException
     */
    public static function getValuesByKeys(array $keys): array
    {
        return array_map(
            fn($key) => static::getValue($key),
            $keys
        );
    }

    /**
     * @throws InvalidMapKeyException
     */
    public static function getKeysByValues(array $values): array
    {
        return array_map(
            fn($value) => static::getKeyByValue($value),
            $values
        );
    }

    /**
     * @throws InvalidMapKeyException
     */
    public static function getKeyByValue($value): string|int|bool
    {
        static::assertHasValue($value);
        $key = array_search($value, self::getAllValues());

        if ($value !== self::getValue($key)) {
            throw new RuntimeException(sprintf('Error on %s in %s for value "%s"', __FUNCTION__, static::class, $value));
        }

        return $key;
    }

    /**
     * @throws InvalidMapKeyException
     */
    public static function assertHasKey($key): void
    {
        if (false === self::hasKey($key)) {
            static::throwInvalidMapKeyException($key);
        }
    }

    public static function getKeys(): array
    {
        return array_keys(static::getAllValues());
    }

    public static function hasKey($key): bool
    {
        return array_key_exists($key, static::getAllValues());
    }
}
