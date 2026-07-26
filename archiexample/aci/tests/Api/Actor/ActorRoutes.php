<?php

declare(strict_types=1);

namespace App\Tests\Api\Actor;

final class ActorRoutes
{
    public const PREFIX = '/api/v1/aci';
    public const ACTORS = self::PREFIX.'/actors';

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
