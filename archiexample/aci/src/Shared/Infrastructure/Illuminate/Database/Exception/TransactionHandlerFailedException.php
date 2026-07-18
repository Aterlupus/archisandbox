<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Illuminate\Database\Exception;

use Exception;
use Throwable;

class TransactionHandlerFailedException extends Exception
{
    public function __construct(string $action, ?Throwable $previous = null)
    {
        $message = sprintf('Transaction handler failed on %s action', $action);
        parent::__construct($message, previous: $previous);
    }
}
