<?php

declare(strict_types=1);

namespace Src\Shared\Infrastructure\Api\Httpbin;

final class HttpbinApiRoutes
{
    public const GET = '/get';
    public const POST = '/post';

    private const STATUS = '/status/%d';

    public static function status(int $code): string
    {
        return sprintf(self::STATUS, $code);
    }

    /**
     * @param array<string, string> $query
     */
    public static function get(array $query = []): string
    {
        if ([] === $query) {
            return self::GET;
        }

        return self::GET.'?'.http_build_query($query);
    }
}
