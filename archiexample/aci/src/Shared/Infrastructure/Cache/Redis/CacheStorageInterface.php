<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Cache\Redis;

use Src\Shared\Infrastructure\Cache\Key\CacheKeyInterface;

interface CacheStorageInterface
{
    public function has(CacheKeyInterface $key): bool;

    public function get(CacheKeyInterface $key): mixed;

    public function set(CacheKeyInterface $key, mixed $value): void;

    public function delete(CacheKeyInterface $key): void;
}
