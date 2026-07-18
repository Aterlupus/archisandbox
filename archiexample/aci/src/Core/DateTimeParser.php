<?php
declare(strict_types=1);

namespace Src\Core;

use DateTime;
use InvalidArgumentException;

class DateTimeParser
{
    public static function getSecondsSince(DateTime $dateTime): int
    {
        $nowTimestamp = time();
        $dateTimeTimestamp = $dateTime->getTimestamp();

        return $nowTimestamp - $dateTimeTimestamp;
    }

    public static function getYearsSince(DateTime $dateTime): int
    {
        return (new DateTime())
            ->diff($dateTime)
            ->y;
    }

    public static function assertIsDateTime(mixed $value): void
    {
        if (false === $value instanceof DateTime) {
            throw new InvalidArgumentException(sprintf('Value "%s" of type "%s" is not DateTime.', ValueParser::serializeValue($value), TypeInspector::getType($value)));
        }
    }

    public static function assertAreDateTimes(array $values): void
    {
        foreach ($values as $value) {
            self::assertIsDateTime($value);
        }
    }
}
