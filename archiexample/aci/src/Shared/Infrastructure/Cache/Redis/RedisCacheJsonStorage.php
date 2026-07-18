<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Cache\Redis;

use Src\Shared\Infrastructure\Cache\Redis\Formatter\CacheStorageFormatterInterface;
use Src\Shared\Infrastructure\Cache\Redis\Formatter\CacheStorageJsonFormatter;

class RedisCacheJsonStorage extends AbstractRedisCacheStorage
{
    protected static function getFormatter(): CacheStorageFormatterInterface
    {
        return new CacheStorageJsonFormatter();
    }
}
