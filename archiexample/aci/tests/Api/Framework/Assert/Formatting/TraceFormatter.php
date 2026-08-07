<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Assert\Formatting;

final class TraceFormatter
{
    /** @var list<string> */
    private const array TRACE_KEYS = ['trace', 'stackTrace', 'stack_trace', 'traceAsString'];

    /**
     * @param array<string, mixed> $payload
     *
     * @return list<string>
     */
    public static function formatLines(array $payload): array
    {
        foreach (self::TRACE_KEYS as $traceKey) {
            if (!isset($payload[$traceKey])) {
                continue;
            }

            return [
                $traceKey.':',
                self::format($payload[$traceKey]),
            ];
        }

        return [];
    }

    public static function format(mixed $trace): string
    {
        if (is_string($trace)) {
            return ResponseBodyTruncator::truncate($trace);
        }

        if (!is_array($trace)) {
            return (string) json_encode($trace, JSON_UNESCAPED_UNICODE);
        }

        return ResponseBodyTruncator::truncate(self::formatFrames($trace));
    }

    /**
     * @param list<mixed> $trace
     */
    private static function formatFrames(array $trace): string
    {
        $formatted = [];

        foreach ($trace as $frame) {
            $line = self::formatFrame($frame);

            if ($line !== null) {
                $formatted[] = $line;
            }
        }

        return implode("\n", $formatted);
    }

    private static function formatFrame(mixed $frame): ?string
    {
        if (is_string($frame)) {
            return $frame;
        }

        if (!is_array($frame)) {
            return null;
        }

        if (!isset($frame['file'], $frame['line'], $frame['function'])) {
            return '  '.json_encode($frame, JSON_UNESCAPED_UNICODE);
        }

        return sprintf(
            '  at %s:%d (%s%s%s)',
            $frame['file'],
            $frame['line'],
            $frame['class'] ?? '',
            $frame['type'] ?? '',
            $frame['function'],
        );
    }
}
