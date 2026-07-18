<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Assert\Formatting;

final class ValidationErrorFormatter
{
    /**
     * @param array<string, mixed> $payload
     *
     * @return list<string>
     */
    public static function formatLines(array $payload): array
    {
        if (!isset($payload['errors']) || !is_array($payload['errors'])) {
            return [];
        }

        $lines = [];

        foreach ($payload['errors'] as $index => $error) {
            $line = self::formatLine($index, $error);

            if ($line !== null) {
                $lines[] = $line;
            }
        }

        return $lines;
    }

    private static function formatLine(int|string $index, mixed $error): ?string
    {
        if (!is_array($error)) {
            return null;
        }

        $message = $error['message'] ?? json_encode($error, JSON_UNESCAPED_UNICODE);

        return sprintf('errors[%d].message: %s', $index, $message);
    }
}
