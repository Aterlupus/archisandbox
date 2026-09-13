<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Request;

use OpenApi\Attributes as OA;

final readonly class AddItemToCollectionRequest
{
    public function __construct(
        public int $version,
        #[OA\Property(format: 'uuid')]
        public string $itemUuid,
    ) {}
}
