<?php

declare(strict_types=1);

namespace App\Tests\Api\Collection;

final class CollectionRoutes
{
    public const string PREFIX = '/api/v1/aci';
    public const string COLLECTIONS = self::PREFIX.'/collections';

    public static function collection(string $uuid): string
    {
        return self::COLLECTIONS.'/'.$uuid;
    }

    public static function collectionItems(string $uuid): string
    {
        return self::collection($uuid).'/items';
    }

    public static function collectionItem(string $collectionUuid, string $itemUuid): string
    {
        return self::collectionItems($collectionUuid).'/'.$itemUuid;
    }
}
