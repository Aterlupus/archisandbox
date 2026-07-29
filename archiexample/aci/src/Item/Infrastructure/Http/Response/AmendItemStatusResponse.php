<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Http\Response;

use Src\Item\Application\Response\ItemResponse;
use Symfony\Component\HttpFoundation\JsonResponse;

final readonly class AmendItemStatusResponse
{
    public function __construct(public ItemResponse $item) {}

    public static function fromCommandResult(ItemResponse $item): self
    {
        return new self($item);
    }

    public function toJsonResponse(int $status = 200): JsonResponse
    {
        return new JsonResponse($this->item, $status);
    }
}
