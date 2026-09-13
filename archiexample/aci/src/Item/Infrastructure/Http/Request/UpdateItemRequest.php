<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Http\Request;

use OpenApi\Attributes as OA;
use Src\Item\Domain\Data\ItemStatusMap;
use Src\Item\Domain\Data\ItemTypeMap;

#[OA\Schema(
    required: ['version', 'name', 'description', 'status', 'type'],
    properties: [
        new OA\Property(property: 'version', type: 'integer', example: 1),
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
    ],
)]
final readonly class UpdateItemRequest
{
    public function __construct(
        public int $version,
        public string $name,
        public string $description,
        public string $status,
        public string $type,
    ) {}
}
