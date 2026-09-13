<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Response;

use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;

final readonly class RemoveActorItemRoleResponse
{
    public function __construct(
        #[OA\Property(format: 'uuid')]
        public string $actorUuid,
        #[OA\Property(format: 'uuid')]
        public string $itemUuid,
    ) {}

    public function toJsonResponse(int $status = 200): JsonResponse
    {
        return new JsonResponse($this, $status);
    }
}
