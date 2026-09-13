<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Request;

use OpenApi\Attributes as OA;
use Src\Actor\Domain\Data\ActorRoleMap;
use Src\Actor\Domain\Data\ActorTypeMap;

#[OA\Schema(
    required: ['name', 'description', 'type', 'roles'],
    properties: [
        new OA\Property(property: 'name', type: 'string', example: 'Ada Lovelace'),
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
final readonly class CreateActorRequest
{
    /**
     * @param string[] $roles
     */
    public function __construct(
        public string $name,
        public string $description,
        public string $type,
        public array $roles,
    ) {}
}
