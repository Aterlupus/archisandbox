<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Cache\Manager;

use Src\Shared\Infrastructure\Cache\Key\CacheKeyInterface;
use Src\Shared\Infrastructure\Cache\Provider\CacheProviderInterface;
use Src\Shared\Infrastructure\Cache\Redis\CacheStorageInterface;

abstract readonly class AbstractCacheManager
{
    abstract protected function getCacheProvider(): CacheProviderInterface;

    abstract protected function getCacheStorage(): CacheStorageInterface;

    public function get(CacheKeyInterface $key): mixed
    {
        if (
            false === $this->getCacheStorage()->has($key) &&
            null !== ($data = $this->getCacheProvider()->getData($key))
        ) {
            $this->set($key, $data);
        }

        return $this->getCacheStorage()->get($key);
    }

    public function set(CacheKeyInterface $key, mixed $data): void
    {
        $this->getCacheStorage()->set($key, $data);
    }

    public function invalidate(CacheKeyInterface $key): void
    {
        $this->getCacheStorage()->delete($key);
    }
}
