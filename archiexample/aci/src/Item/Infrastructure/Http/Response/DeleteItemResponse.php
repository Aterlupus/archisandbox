<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Http\Response;

use Symfony\Component\HttpFoundation\JsonResponse;

final readonly class DeleteItemResponse
{
    public function __construct(public string $uuid) {}

    public function toJsonResponse(int $status = 200): JsonResponse
    {
        return new JsonResponse(['uuid' => $this->uuid], $status);
    }
}
