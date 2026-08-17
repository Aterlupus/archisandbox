<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Bus;

use Illuminate\Container\RewindableGenerator;
use Src\Shared\Application\Bus\QueryBusInterface;
use Src\Shared\Application\Bus\QueryResponseCache;
use Src\Shared\Application\CQRS\QueryInterface;

class QueryBus extends AbstractBus implements QueryBusInterface
{
    public function __construct(
        private readonly RewindableGenerator $queryHandlersGenerator
    ) {}

    protected function getHandlersGenerator(): RewindableGenerator
    {
        return $this->queryHandlersGenerator;
    }

    public function dispatch(QueryInterface $query): mixed
    {
        if ($response = self::getCachedResponse($query)) {
            return $response;
        }

        $response = $this->getHandler($query)($query);
        self::cacheResponse($query, $response);

        return $response;
    }

    /*
     * Caching
     */

    private static function getCachedResponse(QueryInterface $query): mixed
    {
        if (self::isCachingEnabled()) {
            return QueryResponseCache::get($query);
        } else {
            return null;
        }
    }

    private static function cacheResponse(QueryInterface $query, mixed $response): void
    {
        if (self::isCachingEnabled()) {
            QueryResponseCache::store($query, $response);
        }
    }

    private static function isCachingEnabled(): bool
    {
        return (bool) env('QUERY_BUS_CACHING_ENABLED', 1);
    }
}
