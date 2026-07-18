<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Illuminate\Support\Facades\Log;

use Illuminate\Support\Facades\Log;

abstract class AbstractLogger
{
    abstract protected static function getChannel(): string;

    protected static function info(string $message, array $context = []): void
    {
        Log::channel(static::getChannel())->info($message, $context);
    }
}
