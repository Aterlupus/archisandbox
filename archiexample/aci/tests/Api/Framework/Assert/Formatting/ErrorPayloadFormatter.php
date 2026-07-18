<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Assert\Formatting;

final class ErrorPayloadFormatter
{
    /**
     * @param array<mixed> $payload
     *
     * @return list<string>
     */
    public static function formatLines(array $payload): array
    {
        if (array_is_list($payload)) {
            return ExceptionListFormatter::formatLines($payload);
        }

        return [
            ...ScalarFieldFormatter::formatLines($payload),
            ...ValidationErrorFormatter::formatLines($payload),
            ...TraceFormatter::formatLines($payload),
            ...NestedExceptionFormatter::formatLines($payload),
        ];
    }
}
