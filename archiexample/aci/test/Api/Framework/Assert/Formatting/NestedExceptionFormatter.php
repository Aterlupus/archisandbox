<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Assert\Formatting;

final class NestedExceptionFormatter
{
    /**
     * @param array<string, mixed> $payload
     *
     * @return list<string>
     */
    public static function formatLines(array $payload): array
    {
        if (!isset($payload['exception']) || !is_array($payload['exception'])) {
            return [];
        }

        return [
            'exception:',
            ...ErrorPayloadFormatter::formatLines($payload['exception']),
        ];
    }
}
