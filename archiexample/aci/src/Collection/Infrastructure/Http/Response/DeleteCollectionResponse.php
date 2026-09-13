<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Response;

use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;

final readonly class DeleteCollectionResponse
{
    public function __construct(
        #[OA\Property(format: 'uuid')]
        public string $uuid,
    ) {}

    public function toJsonResponse(int $status = 200): JsonResponse
    {
        return new JsonResponse($this, $status);
    }
}
