<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Http\Request;

use OpenApi\Attributes as OA;
use Src\Item\Domain\Data\ItemStatusMap;
use Src\Item\Domain\Data\ItemTypeMap;

#[OA\Schema(
    required: ['name', 'description', 'status', 'type'],
    properties: [
        new OA\Property(property: 'name', type: 'string', example: 'Widget'),
        new OA\Property(property: 'description', type: 'string', example: 'A sample item'),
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
final readonly class CreateItemRequest
{
    public function __construct(
        public string $name,
        public string $description,
        public string $status,
        public string $type,
    ) {}
}
