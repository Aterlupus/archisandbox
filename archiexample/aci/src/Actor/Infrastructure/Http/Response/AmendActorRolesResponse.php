<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Response;

use OpenApi\Attributes as OA;
use Src\Actor\Application\Response\ActorResponse;
use Src\Actor\Domain\Data\ActorRoleMap;
use Src\Actor\Domain\Data\ActorTypeMap;
use Src\Shared\Domain\Data\SystemSettingsMap;
use Symfony\Component\HttpFoundation\JsonResponse;

#[OA\Schema(
    required: ['uuid', 'name', 'description', 'type', 'roles', 'version', 'createdAt'],
    properties: [
        new OA\Property(property: 'uuid', type: 'string', format: 'uuid'),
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
        new OA\Property(property: 'version', type: 'integer'),
        new OA\Property(property: 'createdAt', type: 'string', example: '2026-01-15 10:30:00'),
        new OA\Property(property: 'updatedAt', type: 'string', nullable: true),
    ],
)]
final readonly class AmendActorRolesResponse
{
    /**
     * @param string[] $roles
     */
    public function __construct(
        public string $uuid,
        public string $name,
        public string $description,
        public string $type,
        public array $roles,
        public int $version,
        public string $createdAt,
        public ?string $updatedAt,
    ) {}

    public static function fromQueryResult(ActorResponse $actor): self
    {
        return new self(
            $actor->getUuid(),
            $actor->getName(),
            $actor->getDescription(),
            $actor->getType(),
            $actor->getRoles(),
            $actor->getVersion(),
            $actor->getCreatedAt()->format(SystemSettingsMap::DATETIME_FORMAT),
            $actor->getUpdatedAt()?->format(SystemSettingsMap::DATETIME_FORMAT),
        );
    }

    public function toJsonResponse(int $status = 200): JsonResponse
    {
        return new JsonResponse($this, $status);
    }
}
