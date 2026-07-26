<?php

declare(strict_types=1);

namespace App\Tests\Api\Actor\Arrange\RequestFactory;

use App\Tests\Api\Framework\Arrange\RequestFactory\RequestFactoryInterface;
use Src\Actor\Domain\Data\ActorRoleMap;

final class SetActorItemRoleRequestFactory implements RequestFactoryInterface
{
    /**
     * @return array{version: int, role: string}
     */
    public static function valid(int $version, string $role = ActorRoleMap::VIEWER): array
    {
        return [
            'version' => $version,
            'role' => $role,
        ];
    }

    /**
     * @return array{version: int, role: string}
     */
    public static function invalidRole(int $version, string $role = 'invalid-role'): array
    {
        return [
            'version' => $version,
            'role' => $role,
        ];
    }
}
