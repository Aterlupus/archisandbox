<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Cache\Provider;

use Src\Core\Json\JsonParser;
use Src\Shared\Application\Bus\QueryBusInterface;
use Src\Shared\Application\CQRS\QueryInterface;
use Src\Shared\Domain\UseCase\Exception\EntityNotFoundException;
use Src\Shared\Infrastructure\Cache\Key\CacheKeyInterface;

abstract readonly class AbstractQueryBusCacheProvider implements CacheProviderInterface
{
    abstract protected static function getQuery(CacheKeyInterface $cacheKey): QueryInterface;

    public function __construct(
        private QueryBusInterface $queryBus,
    ) {}

    public function getData(CacheKeyInterface $cacheKey): ?array
    {
        try {
            $query = static::getQuery($cacheKey);
            $response = $this->queryBus->dispatch($query);

            return JsonParser::serialize($response);
        } catch (EntityNotFoundException $e) {
            return null;
        }
    }
}
