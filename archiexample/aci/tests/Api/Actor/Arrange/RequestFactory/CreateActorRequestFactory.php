<?php

declare(strict_types=1);

namespace App\Tests\Api\Actor\Arrange\RequestFactory;

use App\Tests\Api\Framework\Arrange\RequestFactory\RequestFactoryInterface;
use Src\Actor\Domain\Data\ActorRoleMap;
use Src\Actor\Domain\Data\ActorTypeMap;

final class CreateActorRequestFactory implements RequestFactoryInterface
{
    /**
     * @param string[] $roles
     *
     * @return array{name: string, description: string, type: string, roles: string[]}
     */
    public static function valid(
        string $name = 'New Actor',
        string $description = 'New actor description',
        string $type = ActorTypeMap::PERSON,
        array $roles = [ActorRoleMap::OWNER],
    ): array {
        return [
            'name' => $name,
            'description' => $description,
            'type' => $type,
            'roles' => $roles,
        ];
    }

    /**
     * @return array{name: string, description: string, type: string}
     */
    public static function invalidMissingRoles(
        string $name = 'Actor without roles',
        string $description = 'Description',
        string $type = ActorTypeMap::PERSON,
    ): array {
        return [
            'name' => $name,
            'description' => $description,
            'type' => $type,
        ];
    }
}
