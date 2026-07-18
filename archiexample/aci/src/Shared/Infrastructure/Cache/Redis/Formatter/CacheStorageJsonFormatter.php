<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Cache\Redis\Formatter;

use Src\Core\Json\JsonParser;

class CacheStorageJsonFormatter implements CacheStorageFormatterInterface
{
    public function serialize(mixed $data): string|false
    {
        return JsonParser::encode($data);
    }

    public function deserialize(mixed $serializedData): array
    {
        return JsonParser::decode($serializedData);
    }
}
