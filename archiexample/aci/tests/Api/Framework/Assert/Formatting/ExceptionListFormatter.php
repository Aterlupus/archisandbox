<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Assert\Formatting;

final class ExceptionListFormatter
{
    /**
     * @param list<mixed> $payload
     *
     * @return list<string>
     */
    public static function formatLines(array $payload): array
    {
        $lines = [];

        foreach ($payload as $index => $item) {
            if (!is_array($item)) {
                continue;
            }

            $lines[] = sprintf('exception[%d]:', $index);
            array_push($lines, ...ErrorPayloadFormatter::formatLines($item));
        }

        return $lines;
    }
}
