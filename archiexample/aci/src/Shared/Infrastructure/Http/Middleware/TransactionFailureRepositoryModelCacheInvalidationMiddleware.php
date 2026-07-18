<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Src\Shared\Infrastructure\Illuminate\Database\Exception\TransactionHandlerFailedException;
use Src\Shared\Infrastructure\Repository\Cache\RepositoryModelCacheFacade;
use Src\Shared\Infrastructure\Repository\Cache\RepositoryModelCacheRegister;
use Symfony\Component\HttpFoundation\Response;

readonly class TransactionFailureRepositoryModelCacheInvalidationMiddleware
{
    public function __construct(
        private RepositoryModelCacheFacade $repositoryModelCacheFacade,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $this->handleTransactionFailure($response);

        return $response;
    }

    private function handleTransactionFailure(Response $response): void
    {
        if (
            RepositoryModelCacheRegister::wasTransactionAborted() ||
            (($response->exception ?? null) instanceof TransactionHandlerFailedException)
        ) {
            $this->invalidateRegisteredModelsCache();
        }
    }

    private function invalidateRegisteredModelsCache(): void
    {
        foreach (RepositoryModelCacheRegister::getChangedModels() as $model) {
            $this->repositoryModelCacheFacade->invalidate($model);
        }
    }
}
