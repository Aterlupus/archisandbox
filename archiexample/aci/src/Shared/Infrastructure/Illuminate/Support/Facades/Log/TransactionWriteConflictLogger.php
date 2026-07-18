<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Illuminate\Support\Facades\Log;

use Illuminate\Http\Request;
use Throwable;

class TransactionWriteConflictLogger extends AbstractLogger
{
    private const string CHANNEL = 'transaction_write_conflicts';

    protected static function getChannel(): string
    {
        return self::CHANNEL;
    }

    public function logException(Request $request, Throwable $exception): void
    {
        $this::info('Transaction Write Conflict', self::getRequestData($request, $exception));
    }

    private static function getRequestData(Request $request, Throwable $exception): array
    {
        return [
            'method' => $request->method(),
            'url' => $request->getRequestUri(),
            'ip' => $request->ip(),
            'exception_class' => get_class($exception),
            'exception_message' => $exception->getMessage(),
            'exception_trace' => $exception->getTraceAsString(),
        ];
    }
}
