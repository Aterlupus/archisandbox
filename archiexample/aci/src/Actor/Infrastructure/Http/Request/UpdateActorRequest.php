<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Request;

use OpenApi\Attributes as OA;
use Src\Actor\Domain\Data\ActorRoleMap;
use Src\Actor\Domain\Data\ActorTypeMap;

#[OA\Schema(
    required: ['version', 'name', 'description', 'type', 'roles'],
    properties: [
        new OA\Property(property: 'version', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string'),
        new OA\Property(property: 'description', type: 'string'),
        new OA\Property(
            property: 'type',
            type: 'string',
            enum: [ActorTypeMap::PERSON, ActorTypeMap::ORGANIZATION, ActorTypeMap::SYSTEM],
        ),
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
final readonly class UpdateActorRequest
{
    /**
     * @param string[] $roles
     */
    public function __construct(
        public int $version,
        public string $name,
        public string $description,
        public string $type,
        public array $roles,
    ) {}
}
