<?php
declare(strict_types=1);

namespace Src\Core;

use DateTime;
use RuntimeException;
use Stringable;

class ValueParser
{
    public static function serializeValue(mixed $value): string
    {
        return match (true) {
            is_null($value) => 'null',
            is_bool($value) => $value ? 'true' : 'false',
            is_int($value), is_float($value), $value instanceof Stringable => (string) $value,
            is_string($value) => $value,
            default => throw new RuntimeException(sprintf('Unserializable value "%s", of type "%s"', $value, TypeInspector::getType($value))),
        };
    }

    public static function dateTime(DateTime|array|string|null $value): ?DateTime
    {
        if (null === $value) {
            return null;
        } else if ($value instanceof DateTime) {
            return $value;
        } else {
            return new DateTime($value);
        }
    }

    public static function dateTimes(?array $values): array
    {
        return array_map(
            fn(DateTime|array|string $value) => self::dateTime($value),
            $values ?? []
        );
    }
}
