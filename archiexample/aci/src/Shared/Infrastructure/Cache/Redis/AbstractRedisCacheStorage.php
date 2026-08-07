<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Cache\Redis;

use Src\Shared\Infrastructure\Cache\Key\CacheKeyInterface;
use Src\Shared\Infrastructure\Cache\Redis\Formatter\CacheStorageFormatterInterface;
use Src\Shared\Infrastructure\Illuminate\Support\Facades\RedisClient;

abstract class AbstractRedisCacheStorage implements CacheStorageInterface
{
    abstract protected static function getFormatter(): CacheStorageFormatterInterface;

    private int $cacheTTL;

    public function __construct()
    {
        $this->cacheTTL = (int) config('redis.ttl');
    }

    public function has(CacheKeyInterface $key): bool
    {
        return RedisClient::exists($key);
    }

    public function get(CacheKeyInterface $key): mixed
    {
        $serializedData = RedisClient::get($key);

        if (null !== $serializedData) {
            return static::getFormatter()->deserialize($serializedData);
        } else {
            return null;
        }
    }

    public function set(CacheKeyInterface $key, mixed $value): void
    {
        $serializedData = static::getFormatter()->serialize($value);

        RedisClient::set($key, $serializedData, $this->cacheTTL);
    }

    public function delete(CacheKeyInterface $key): void
    {
        RedisClient::delete($key);
    }

    public function setCacheTTL(int $cacheTTL): void
    {
        $this->cacheTTL = $cacheTTL;
    }
}
