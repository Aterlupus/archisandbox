<?php

declare(strict_types=1);

namespace App\Tests\Api\Item;

final class ItemRoutes
{
    public const PREFIX = '/api/v1/aci';
    public const ITEMS = self::PREFIX.'/items';

    public static function item(string $uuid): string
    {
        return self::ITEMS.'/'.$uuid;
    }

    public static function itemStatus(string $uuid): string
    {
        return self::item($uuid).'/status';
    }
}
