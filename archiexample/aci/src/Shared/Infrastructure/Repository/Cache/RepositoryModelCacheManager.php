<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Repository\Cache;

use Src\Shared\Infrastructure\Cache\Key\CacheKeyInterface;
use Src\Shared\Infrastructure\Cache\Redis\RedisCacheSerializationStorage;
use Src\Shared\Infrastructure\Illuminate\Database\Eloquent\AbstractModel;
use Src\User\Infrastructure\Illuminate\Database\Eloquent\UserModel;

readonly class RepositoryModelCacheManager
{
    public function __construct(
        private RepositoryModelCacheProvider $cacheProvider,
        private RedisCacheSerializationStorage $cacheStorage,
    ) {}

    protected function getCacheProvider(): RepositoryModelCacheProvider
    {
        return $this->cacheProvider;
    }

    protected function getCacheStorage(): RedisCacheSerializationStorage
    {
        return $this->cacheStorage;
    }

    public function get(CacheKeyInterface $key): mixed
    {
        if (
            false === $this->getCacheStorage()->has($key) &&
            null !== ($data = $this->getCacheProvider()->getData($key))
        ) {
            $this->set($data);
        }

        return $this->getCacheStorage()->get($key);
    }

    public function set(AbstractModel $model): void
    {
        $this->executeForEveryModelIdentifier(
            $model,
            fn(CacheKeyInterface $key) => $this->getCacheStorage()->set($key, $model),
        );
    }

    public function invalidate(AbstractModel $model): void
    {
        $this->executeForEveryModelIdentifier(
            $model,
            fn(CacheKeyInterface $key) => $this->getCacheStorage()->delete($key),
        );
    }

    public function invalidateUserByEmail(string $email): void
    {
        $key = new RepositoryModelCacheKey(
            UserModel::class,
            'email',
            $email
        );

        $this->getCacheStorage()->delete($key);
    }

    private function executeForEveryModelIdentifier(AbstractModel $model, callable $execution): void
    {
        foreach ($model::getCacheableIdentifiers() as $identifier) {
            $value = $model->getAttribute($identifier);

            if (null !== $value) {
                $key = new RepositoryModelCacheKey(
                    $model::class,
                    $identifier,
                    $value
                );

                $execution($key);
            }
        }
    }

}
