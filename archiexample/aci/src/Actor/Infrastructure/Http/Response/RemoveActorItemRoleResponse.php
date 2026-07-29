<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Response;

use Symfony\Component\HttpFoundation\JsonResponse;

final readonly class RemoveActorItemRoleResponse
{
    public function __construct(
        public string $actorUuid,
        public string $itemUuid,
    ) {}

    public function toJsonResponse(int $status = 200): JsonResponse
    {
        return new JsonResponse([
            'actorUuid' => $this->actorUuid,
            'itemUuid' => $this->itemUuid,
        ], $status);
    }
}
