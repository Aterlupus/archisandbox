<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Repository\Cache;

use Illuminate\Database\Eloquent\Model;
use Src\Shared\Domain\Transaction\TransactionManager;
use Src\Shared\Infrastructure\Cache\Key\CacheKeyInterface;
use Src\Shared\Infrastructure\Cache\Provider\CacheProviderInterface;

readonly class RepositoryModelCacheProvider implements CacheProviderInterface
{
    /**
     * @param RepositoryModelCacheKey $cacheKey
     */
    public function getData(CacheKeyInterface $cacheKey): ?object
    {
        TransactionManager::startTransaction();

        $model = self::getModel(
            $cacheKey->getModelClass(),
            $cacheKey->getIdentifierName(),
            $cacheKey->getIdentifierValue()
        );

        TransactionManager::commitTransaction();

        return $model;
    }

    /**
     * @param Model&string $modelClass
     */
    private static function getModel(string $modelClass, string $identifierName, string|int $identifierValue): ?object
    {
        return $modelClass::query()->where($identifierName, $identifierValue)->first();
    }
}
