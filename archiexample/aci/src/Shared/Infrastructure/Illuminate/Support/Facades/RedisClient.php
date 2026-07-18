<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Illuminate\Support\Facades;

use Illuminate\Support\Facades\Redis;
use Stringable;

class RedisClient
{
    // $value is constrained to ?string because of how project uses the method. This can be changed in the future.
    public static function set(Stringable|string $key, ?string $value, ?int $ttlSeconds = null): void
    {
        if (null !== $ttlSeconds) {
            Redis::setex($key, $ttlSeconds, $value);
        } else {
            Redis::set($key, $value);
        }
    }

    // returned value is constrained to ?string because of how project uses the method. This can be changed in the future.
    public static function get(Stringable|string $key): ?string
    {
        return Redis::get($key);
    }

    public static function keys(Stringable|string $pattern): array
    {
        return Redis::keys($pattern);
    }

    public static function exists(Stringable|string $key): bool
    {
        return 0 !== Redis::exists($key);
    }

    public static function delete(Stringable|string $key): void
    {
        Redis::del($key);
    }

    public static function flushAll(): void
    {
        Redis::flushall();
    }
}
