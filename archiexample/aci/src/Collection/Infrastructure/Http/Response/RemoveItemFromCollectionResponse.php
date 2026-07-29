<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Response;

use Src\Collection\Application\Response\CollectionResponse;
use Symfony\Component\HttpFoundation\JsonResponse;

final readonly class RemoveItemFromCollectionResponse
{
    public function __construct(public CollectionResponse $collection) {}

    public static function fromCommandResult(CollectionResponse $collection): self
    {
        return new self($collection);
    }

    public function toJsonResponse(int $status = 200): JsonResponse
    {
        return new JsonResponse($this->collection, $status);
    }
}
