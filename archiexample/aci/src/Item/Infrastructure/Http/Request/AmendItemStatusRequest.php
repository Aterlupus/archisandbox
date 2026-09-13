<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Http\Request;

use OpenApi\Attributes as OA;
use Src\Item\Domain\Data\ItemStatusMap;

#[OA\Schema(
    required: ['version', 'status'],
    properties: [
        new OA\Property(property: 'version', type: 'integer', example: 1),
        new OA\Property(
            property: 'status',
            type: 'string',
            enum: [ItemStatusMap::PLANNED, ItemStatusMap::EXISTING, ItemStatusMap::LIQUIDATED],
        ),
    ],
)]
final readonly class AmendItemStatusRequest
{
    public function __construct(
        public int $version,
        public string $status,
    ) {}
}
