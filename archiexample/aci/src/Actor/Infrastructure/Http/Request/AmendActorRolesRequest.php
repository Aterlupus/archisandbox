<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Request;

use OpenApi\Attributes as OA;
use Src\Actor\Domain\Data\ActorRoleMap;

#[OA\Schema(
    required: ['version', 'roles'],
    properties: [
        new OA\Property(property: 'version', type: 'integer', example: 1),
        new OA\Property(
            property: 'roles',
            type: 'array',
            items: new OA\Items(
                type: 'string',
                enum: [ActorRoleMap::OWNER, ActorRoleMap::VIEWER, ActorRoleMap::CONSUMER, ActorRoleMap::PRODUCER],
            ),
        ),
    ],
)]
final readonly class AmendActorRolesRequest
{
    /**
     * @param string[] $roles
     */
    public function __construct(
        public int $version,
        public array $roles,
    ) {}
}
