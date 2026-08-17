<?php
declare(strict_types=1);

namespace Src\Shared\Application\CQRS\Search;

use DateTime;

trait SearchValuesParserTrait
{
    protected static function parseArray(array|string|null $datum): ?array
    {
        if (null === $datum) {
            return null;
        } else if (is_array($datum)) {
            return $datum;
        } else {
            return [$datum];
        }
    }

    protected static function parseInt(string|int|null $datum): ?int
    {
        return null !== $datum ? (int) $datum : null;
    }

    protected static function parseBool(int|bool|null $datum): ?bool
    {
        return null !== $datum ? (bool) $datum : null;
    }

    protected static function parseDateTime(DateTime|string|null $datum): ?DateTime
    {
        if (null === $datum) {
            return null;
        } else if ($datum instanceof DateTime) {
            return $datum;
        } else {
            return new DateTime($datum);
        }
    }
}
