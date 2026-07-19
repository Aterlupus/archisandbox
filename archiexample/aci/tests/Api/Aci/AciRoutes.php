<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci;

final class AciRoutes
{
    public const PREFIX = '/api/v1/aci';

    public const ITEMS = self::PREFIX.'/items';
    public const COLLECTIONS = self::PREFIX.'/collections';
    public const ACTORS = self::PREFIX.'/actors';

    public static function item(string $uuid): string
    {
        return self::ITEMS.'/'.$uuid;
    }

    public static function itemStatus(string $uuid): string
    {
        return self::item($uuid).'/status';
    }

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

    public static function actor(string $uuid): string
    {
        return self::ACTORS.'/'.$uuid;
    }

    public static function actorRoles(string $uuid): string
    {
        return self::actor($uuid).'/roles';
    }

    public static function actorItemRole(string $actorUuid, string $itemUuid): string
    {
        return self::actor($actorUuid).'/items/'.$itemUuid.'/role';
    }
}
