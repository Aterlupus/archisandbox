<?php
declare(strict_types=1);

namespace Src\Shared\Application\Bus;

use Src\Shared\Application\CQRS\QueryInterface;

class QueryResponseCache
{
    private const array NON_CACHEABLE_QUERIES = [];

    private static array $responses = [];

    public static function get(QueryInterface $query): mixed
    {
        return self::$responses[self::getQueryKey($query)] ?? null;
    }

    public static function store(QueryInterface $query, mixed $response): void
    {
        if (self::isCacheable($query)) {
            self::$responses[self::getQueryKey($query)] = $response;
        }
    }

    public static function clear(): void
    {
        self::$responses = [];
    }

    private static function isCacheable(QueryInterface $query): bool
    {
        return false === in_array(get_class($query), self::NON_CACHEABLE_QUERIES, true);
    }

    private static function getQueryKey(QueryInterface $query): string
    {
        return md5(serialize($query));
    }
}
