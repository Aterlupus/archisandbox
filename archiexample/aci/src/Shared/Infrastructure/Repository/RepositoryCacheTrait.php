<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Repository;

use Illuminate\Database\Eloquent\Model;
use Src\Shared\Infrastructure\Illuminate\Database\Eloquent\AbstractModel;
use Src\Shared\Infrastructure\Repository\Cache\RepositoryModelCacheFacade;

trait RepositoryCacheTrait
{
    abstract protected static function getModelClass(): Model|string;

    private function isQueryCacheable(array $criteria): bool
    {
        return self::getEntityRepositoryCacheFacade()->isQueryCacheable(static::getModelClass(), $criteria);
    }

    private function getCachedModel(array $criteria): ?object
    {
        return self::getEntityRepositoryCacheFacade()->get(static::getModelClass(), $criteria);
    }

    private function setCacheModel(AbstractModel $model): void
    {
        self::getEntityRepositoryCacheFacade()->set($model);
    }

    private static function getEntityRepositoryCacheFacade(): RepositoryModelCacheFacade
    {
        static $cacheFacade;

        if (false === isset($cacheFacade)) {
            $cacheFacade = app(RepositoryModelCacheFacade::class);
        }

        return $cacheFacade;
    }
}
