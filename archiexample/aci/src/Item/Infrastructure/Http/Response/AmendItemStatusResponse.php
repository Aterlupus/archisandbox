<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Http\Response;

use OpenApi\Attributes as OA;
use Src\Item\Application\Response\ItemResponse;
use Src\Item\Domain\Data\ItemStatusMap;
use Src\Item\Domain\Data\ItemTypeMap;
use Src\Shared\Domain\Data\SystemSettingsMap;
use Symfony\Component\HttpFoundation\JsonResponse;

#[OA\Schema(
    required: ['uuid', 'name', 'description', 'status', 'type', 'version', 'createdAt'],
    properties: [
        new OA\Property(property: 'uuid', type: 'string', format: 'uuid'),
        new OA\Property(property: 'name', type: 'string'),
        new OA\Property(property: 'description', type: 'string'),
        new OA\Property(
            property: 'status',
            type: 'string',
            enum: [ItemStatusMap::PLANNED, ItemStatusMap::EXISTING, ItemStatusMap::LIQUIDATED],
        ),
        new OA\Property(
            property: 'type',
            type: 'string',
            enum: [ItemTypeMap::MATERIAL, ItemTypeMap::VIRTUAL, ItemTypeMap::ABSTRACT],
        ),
        new OA\Property(property: 'version', type: 'integer'),
        new OA\Property(property: 'createdAt', type: 'string', example: '2026-01-15 10:30:00'),
        new OA\Property(property: 'updatedAt', type: 'string', nullable: true, example: '2026-01-16 12:00:00'),
    ],
)]
final readonly class AmendItemStatusResponse
{
    public function __construct(
        public string $uuid,
        public string $name,
        public string $description,
        public string $status,
        public string $type,
        public int $version,
        public string $createdAt,
        public ?string $updatedAt,
    ) {}

    public static function fromQueryResult(ItemResponse $item): self
    {
        return new self(
            $item->getUuid(),
            $item->getName(),
            $item->getDescription(),
            $item->getStatus(),
            $item->getType(),
            $item->getVersion(),
            $item->getCreatedAt()->format(SystemSettingsMap::DATETIME_FORMAT),
            $item->getUpdatedAt()?->format(SystemSettingsMap::DATETIME_FORMAT),
        );
    }

    public function toJsonResponse(int $status = 200): JsonResponse
    {
        return new JsonResponse($this, $status);
    }
}
