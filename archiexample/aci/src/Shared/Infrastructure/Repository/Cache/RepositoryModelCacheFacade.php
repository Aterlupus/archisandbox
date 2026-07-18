<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Repository\Cache;

use Src\Core\Set;
use Src\Shared\Infrastructure\Illuminate\Database\Eloquent\AbstractModel;
use Webmozart\Assert\Assert;

readonly class RepositoryModelCacheFacade
{
    public function __construct(
        private RepositoryModelCacheManager $cacheManager
    ) {}

    public function isQueryCacheable(AbstractModel|string $modelClass, array $criteria): bool
    {
        if (false === self::isRepositoryCacheDisabled() && 1 === count($criteria)) {
            [$key] = self::getCriteriaKeyValue($criteria);

            return in_array($key, $modelClass::getCacheableIdentifiers(), true);
        } else {
            return false;
        }
    }

    public function get(string $modelClass, array $criteria)
    {
        [$key, $value] = self::getCriteriaKeyValue($criteria);

        $cacheKey = new RepositoryModelCacheKey($modelClass, $key, $value);

        return $this->cacheManager->get($cacheKey);
    }

    public function set(AbstractModel $model): void
    {
        $this->cacheManager->set($model);
    }

    public function invalidate(AbstractModel $model): void
    {
        $this->cacheManager->invalidate($model);
    }

    public function invalidateUserByEmail(string $email): void
    {
        $this->cacheManager->invalidateUserByEmail($email);
    }

    private static function getCriteriaKeyValue(array $criteria): array
    {
        Assert::count($criteria, 1);

        $key = Set::getOnly(array_keys($criteria));
        $value = Set::getOnly(array_values($criteria));

        return [$key, $value];
    }

    private static function isRepositoryCacheDisabled(): bool
    {
        return 1 === (int) env('DISABLE_REPOSITORY_CACHE');
    }
}
