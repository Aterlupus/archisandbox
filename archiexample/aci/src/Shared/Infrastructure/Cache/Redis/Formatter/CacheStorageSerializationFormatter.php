<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Cache\Redis\Formatter;

class CacheStorageSerializationFormatter implements CacheStorageFormatterInterface
{
    public function serialize(mixed $data): string
    {
        return serialize($data);
    }

    public function deserialize(mixed $serializedData): mixed
    {
        return unserialize($serializedData);
    }
}
