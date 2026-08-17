<?php
declare(strict_types=1);

namespace Src\Core\Debug;

class StackTraceHelper
{
    public static function getStackTraceMessage(): string
    {
        return "StackTrace:\n" . self::getStackTrace("\n", true);
    }

    public static function getStackTrace(string $delimiter = "\n", bool $pruneSelf = false): string
    {
        return StackTraceFormatter::format(self::debugBacktrace($pruneSelf), $delimiter);
    }

    public static function debugBacktrace(bool $pruneSelf = false): array
    {
        $backtrace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);

        if ($pruneSelf) {
            return self::pruneSelfFromBacktrace($backtrace);
        } else {
            return $backtrace;
        }
    }

    private static function pruneSelfFromBacktrace(array $backtrace): array
    {
        foreach ($backtrace as $index => $step) {
            if (array_key_exists('class', $step) && static::class === $step['class']) {
                unset($backtrace[$index]);
            }
        }

        return array_values($backtrace);
    }
}
