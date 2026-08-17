<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Src\Shared\Infrastructure\Illuminate\Support\Facades\Log\TransactionWriteConflictLogger;
use Symfony\Component\HttpFoundation\Response;

readonly class TransactionWriteConflictMiddleware
{
    public function __construct(
        private TransactionWriteConflictLogger $logger,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $this->handleLogging($request, $response);

        return $response;
    }

    private function handleLogging(Request $request, Response $response): void
    {
        //TODO: adjust for PostgreSQL write conflict or remove the class
//        if ($response->exception ?? null instanceof BulkWriteException) {
//            $this->logger->logException($request, $response->exception);
//        }
    }
}
