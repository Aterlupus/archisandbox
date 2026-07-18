<?php
declare(strict_types=1);

namespace Src\Core;

use InvalidArgumentException;
use Webmozart\Assert\Assert;

class StringParser
{
    public static function contains(string $string, string $needle): bool
    {
        return str_contains($string, $needle);
    }

    public static function containsAny(string $string, array $needles): bool
    {
        return Set::isAny($needles, function(string $needle) use ($string) {
            return self::contains($string, $needle);
        });
    }

    public static function startsWith(string $string, string $needle): bool
    {
        $length = strlen($needle);

        return substr($string, 0, $length) === $needle;
    }

    public static function endsWith(string $string, string $needle): bool
    {
        $length = strlen($needle);
        if ($length == 0) {
            return true;
        }

        return substr($string, -$length) === $needle;
    }

    public static function isSurroundedBy(string $string, string $needle): bool
    {
        return self::startsWith($string, $needle)
            && self::endsWith($string, $needle);
    }

    public static function trimToLength(string $string, int $limit): string
    {
        Assert::greaterThanEq($limit, 0);
        return substr($string, 0, $limit);
    }

    public static function trimUpToFirstOccurrence(string $string, string $needle): string
    {
        $position = strpos($string, $needle);

        if (false === $position) {
            return $string;
        } else {
            return self::trimToLength(
                $string,
                $position
            );
        }
    }

    public static function replaceWithHtmlEntities(
        string $content,
        array $characters,
        ?int &$count = null
    ): string {
        return str_replace(
            $characters,
            array_map(
                fn(string $character) => htmlentities($character),
                $characters
            ),
            $content,
            $count
        );
    }

    public static function getExplodedTrimmed(string $delimiter, string $string): array
    {
        return array_map(fn(string $element) => trim($element), explode($delimiter, $string));
    }

    public static function getLastOfExploded(string $delimiter, string $string): string
    {
        return Set::getLast(explode($delimiter, $string));
    }

    public static function explodeByLast(string $delimiter, string $string): array
    {
        $delimiterPosition = strrpos($string, $delimiter);

        if (false === $delimiterPosition) {
            return [$string, null];
        } else {
            return [
                substr($string, 0, $delimiterPosition),
                substr($string, $delimiterPosition + 1)
            ];
        }
    }

    public static function getRegexMatches(string $content, string $pattern): array
    {
        preg_match($pattern, $content, $matches);

        return $matches;
    }

    public static function assertIsString(mixed $value): void
    {
        if (false === is_string($value)) {
            throw new InvalidArgumentException(sprintf('Value "%s" of type "%s" is not string.', ValueParser::serializeValue($value), TypeInspector::getType($value)));
        }
    }

    public static function assertAreStrings(array $values): void
    {
        foreach ($values as $value) {
            self::assertIsString($value);
        }
    }
}
