<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Response;

use OpenApi\Attributes as OA;
use Src\Collection\Application\Response\CollectionResponse;
use Src\Shared\Domain\Data\SystemSettingsMap;
use Symfony\Component\HttpFoundation\JsonResponse;

#[OA\Schema(
    required: ['uuid', 'name', 'description', 'itemUuids', 'version', 'createdAt'],
    properties: [
        new OA\Property(property: 'uuid', type: 'string', format: 'uuid'),
        new OA\Property(property: 'name', type: 'string'),
        new OA\Property(property: 'description', type: 'string'),
        new OA\Property(
            property: 'itemUuids',
            type: 'array',
            items: new OA\Items(type: 'string', format: 'uuid'),
        ),
        new OA\Property(property: 'version', type: 'integer'),
        new OA\Property(property: 'createdAt', type: 'string', example: '2026-01-15 10:30:00'),
        new OA\Property(property: 'updatedAt', type: 'string', nullable: true),
    ],
)]
final readonly class RemoveItemFromCollectionResponse
{
    /**
     * @param string[] $itemUuids
     */
    public function __construct(
        public string $uuid,
        public string $name,
        public string $description,
        public array $itemUuids,
        public int $version,
        public string $createdAt,
        public ?string $updatedAt,
    ) {}

    public static function fromQueryResult(CollectionResponse $collection): self
    {
        return new self(
            $collection->getUuid(),
            $collection->getName(),
            $collection->getDescription(),
            $collection->getItemUuids(),
            $collection->getVersion(),
            $collection->getCreatedAt()->format(SystemSettingsMap::DATETIME_FORMAT),
            $collection->getUpdatedAt()?->format(SystemSettingsMap::DATETIME_FORMAT),
        );
    }

    public function toJsonResponse(int $status = 200): JsonResponse
    {
        return new JsonResponse($this, $status);
    }
}
