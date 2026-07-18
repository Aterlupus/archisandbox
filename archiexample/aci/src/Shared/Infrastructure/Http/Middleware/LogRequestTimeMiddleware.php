<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Src\Shared\Infrastructure\Illuminate\Support\Facades\Log\RequestTimeLogger;
use Symfony\Component\HttpFoundation\Response;

readonly class LogRequestTimeMiddleware
{
    public function __construct(
        private RequestTimeLogger $logger,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        $this->logger->logRequestTime($request, $response);
    }
}
