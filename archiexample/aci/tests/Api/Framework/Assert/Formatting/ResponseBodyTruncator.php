<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Assert\Formatting;

final class ResponseBodyTruncator
{
    private const int MAX_BODY_LENGTH = 10_000;

    public static function truncate(string $value): string
    {
        if (strlen($value) <= self::MAX_BODY_LENGTH) {
            return $value;
        }

        return substr($value, 0, self::MAX_BODY_LENGTH)."\n... (truncated)";
    }
}
