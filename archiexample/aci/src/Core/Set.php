<?php
declare(strict_types=1);

namespace Src\Core;

use LogicException;
use Webmozart\Assert\Assert;

class Set
{
    public static function isAny(iterable $set, callable $condition): bool
    {
        foreach ($set as $key => $element) {
            if (true === $condition($element, $key)) {
                return true;
            }
        }

        return false;
    }

    public static function isEvery(iterable $set, callable $condition): bool
    {
        foreach ($set as $key => $element) {
            if (false === $condition($element, $key)) {
                return false;
            }
        }

        return true;
    }

    public static function getOnly(iterable $set)
    {
        $set = iterator_to_array($set);

        if (1 < count($set)) {
            throw new LogicException('Given set should contain only one element');
        } else if (1 > count($set)) {
            throw new LogicException('Given set shouldn\'t be empty');
        }

        return reset($set);
    }

    public static function getFirst(array $set)
    {
        Assert::notEmpty($set, 'Given set should contain at least one element');

        return reset($set);
    }

    public static function getFirstWhich(array $set, callable $condition)
    {
        foreach ($set as $item) {
            if (true === $condition($item)) {
                return $item;
            }
        }

        return null;
    }

    public static function getFirstNotEmpty(array $set)
    {
        return self::getFirstWhich($set, function ($element) {
            return false === empty($element);
        });
    }

    public static function getLast(array $set, bool $nullIfEmpty = false)
    {
        if (true === $nullIfEmpty && 0 === count($set)) {
            return null;
        } else {
            Assert::notEmpty($set, 'Given set should contain at least one element');
        }

        return end($set);
    }

    public static function getSum(array $set, callable $getValue): int
    {
        $sum = 0;
        foreach ($set as $element) {
            $sum += $getValue($element);
        }

        return $sum;
    }

    public static function applyValues(array $set, array $values): array
    {
        foreach ($values as $key => $value) {
            $set[$key] = $value;
        }

        return $set;
    }

    public static function replaceKey(array &$set, string $key, string $newKey, bool $ignoreMissing = false): void
    {
        if ($ignoreMissing) {
            $set[$newKey] = $set[$key] ?? null;
        } else {
            $set[$newKey] = $set[$key];
        }

        unset($set[$key]);
    }

    public static function getRecursivelyConditionally(array $array, callable $condition): array
    {
        $results = [];
        array_walk_recursive($array, function ($value) use ($condition, &$results) {
            if ($condition($value)) {
                $results[] = $value;
            }
        });

        return $results;
    }

    public static function replaceRecursivelyConditionally(array $array, callable $condition, callable|array $replacement): array
    {
        if (is_callable($replacement)) {
            return self::replaceRecursivelyConditionallyWithCallback($array, $condition, $replacement);
        } else if (is_array($replacement)) {
            return self::replaceRecursivelyConditionallyWithValues($array, $condition, $replacement);
        } else {
            throw new LogicException('Replacement should be either callable or array');
        }
    }

    private static function replaceRecursivelyConditionallyWithValues(array $array, callable $condition, array $replacements): array
    {
        array_walk_recursive($array, function (&$value) use($condition, $replacements) {
            static $i = 0;
            if ($condition($value)) {
                $value = $replacements[$i++];
            }
        });

        return $array;
    }

    private static function replaceRecursivelyConditionallyWithCallback(array $array, callable $condition, callable $replacementCallback): array
    {
        array_walk_recursive(
            $array,
            fn(&$value) => $value = $condition($value) ? $replacementCallback($value) : $value
        );

        return $array;
    }

    public static function getRandomSubset(array $set, ?int $count): array
    {
        shuffle($set);

        return array_slice($set, 0, $count);
    }

    public static function dereference(array $set, string $key): array
    {
        return array_map(
            fn($element) => $element[$key],
            $set
        );
    }

    public static function mapKeysAndValues(
        iterable $elements,
        callable $getKey,
        callable $getValue,
    ): array {
        $errors = [];
        foreach ($elements as $key => $element) {
            $key = $getKey($element, $key);
            $value = $getValue($element, $key);

            $errors[$key] = $value;
        }

        return $errors;
    }
}
