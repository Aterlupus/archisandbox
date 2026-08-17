<?php
declare(strict_types=1);

namespace Src\Core;

use Webmozart\Assert\Assert;

class Imploder
{
    public static function char(string $char, array $values): string
    {
        return implode($char, $values);
    }

    public static function underscore(array $values): string
    {
        return self::char('_', $values);
    }

    public static function newline(array $values): string
    {
        return self::char("\n", $values);
    }

    public static function comma(array $values): string
    {
        return self::char(', ', $values);
    }

    public static function commaAnd(array $values): string
    {
        return self::finishedComma('and', $values);
    }

    public static function commaOr(array $values): string
    {
        return self::finishedComma('or', $values);
    }

    public static function commaWithKeys(string $keyGlue, array $values): string
    {
        $keysValues = [];
        foreach ($values as $key => $value) {
            $keysValues[] = self::char($keyGlue, [$key, $value]);
        }

        return self::comma($keysValues);
    }

    private static function finishedComma(string $finishingGlue, array $values): string
    {
        Assert::minCount($values, 1);
        if (1 < count($values)) {
            $lastValue = array_pop($values);
            return sprintf('%s %s %s', self::comma($values), $finishingGlue, $lastValue);
        } else {
            return reset($values);
        }
    }
}

