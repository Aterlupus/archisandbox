<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Cache\Redis\Formatter;

interface CacheStorageFormatterInterface
{
    public function serialize(mixed $data): mixed;

    public function deserialize(mixed $serializedData): mixed;
}
