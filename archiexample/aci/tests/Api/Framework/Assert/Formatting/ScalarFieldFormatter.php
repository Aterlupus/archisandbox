<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Assert\Formatting;

final class ScalarFieldFormatter
{
    /** @var list<string> */
    private const array SCALAR_DETAIL_KEYS = [
        'detail',
        'title',
        'message',
        'error',
        'description',
        'class',
        'file',
        'line',
        'status',
    ];

    /**
     * @param array<string, mixed> $payload
     *
     * @return list<string>
     */
    public static function formatLines(array $payload): array
    {
        $lines = [];

        foreach (self::SCALAR_DETAIL_KEYS as $key) {
            if (!isset($payload[$key]) || !is_scalar($payload[$key])) {
                continue;
            }

            $lines[] = sprintf('%s: %s', $key, $payload[$key]);
        }

        return $lines;
    }
}
