<?php
declare(strict_types=1);

namespace Src\Core\Debug;

class StackTraceFormatter
{
    public static function format(array $stackTrace, string $delimiter = "\n"): string
    {
        $traceString = '';
        foreach ($stackTrace as $stackElement) {
            $traceString .= ($stackElement['class'] ?? '').' '.$stackElement['function'].' '.($stackElement['line'] ?? '') . $delimiter;
        }
        return $traceString;
    }
}
