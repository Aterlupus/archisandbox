<?php

declare(strict_types=1);

namespace App\Tests\Api\Actor\Arrange\RequestFactory;

use App\Tests\Api\Framework\Arrange\RequestFactory\RequestFactoryInterface;
use Src\Actor\Domain\Data\ActorRoleMap;

final class AmendActorRolesRequestFactory implements RequestFactoryInterface
{
    /**
     * @param string[] $roles
     *
     * @return array{version: int, roles: string[]}
     */
    public static function valid(int $version, array $roles = [ActorRoleMap::PRODUCER]): array
    {
        return [
            'version' => $version,
            'roles' => $roles,
        ];
    }

    /**
     * @return array{version: int, roles: string[]}
     */
    public static function invalidRole(int $version, string $role = 'invalid-role'): array
    {
        return [
            'version' => $version,
            'roles' => [$role],
        ];
    }
}
