<?php

declare(strict_types=1);

namespace App\Tests\Api\Actor\Arrange\RequestFactory;

use App\Tests\Api\Framework\Arrange\RequestFactory\RequestFactoryInterface;
use Src\Actor\Domain\Data\ActorRoleMap;
use Src\Actor\Domain\Data\ActorTypeMap;

final class UpdateActorRequestFactory implements RequestFactoryInterface
{
    /**
     * @param string[] $roles
     *
     * @return array{version: int, name: string, description: string, type: string, roles: string[]}
     */
    public static function valid(
        int $version,
        string $name = 'Updated Actor',
        string $description = 'Updated actor description',
        string $type = ActorTypeMap::ORGANIZATION,
        array $roles = [ActorRoleMap::VIEWER, ActorRoleMap::CONSUMER],
    ): array {
        return [
            'version' => $version,
            'name' => $name,
            'description' => $description,
            'type' => $type,
            'roles' => $roles,
        ];
    }
}
