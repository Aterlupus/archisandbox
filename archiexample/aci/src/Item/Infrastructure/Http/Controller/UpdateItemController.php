<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Http\Controller;

use Src\Item\Application\UpdateItem\UpdateItemCommand;
use Src\Item\Application\UpdateItem\UpdateItemCommandHandler;
use Src\Shared\Infrastructure\Http\JsonApiControllerTrait;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class UpdateItemController
{
    use JsonApiControllerTrait;

    #[Route('/api/v1/aci/items/{uuid}', methods: ['PATCH'])]
    public function __invoke(string $uuid, Request $request, UpdateItemCommandHandler $handler): JsonResponse
    {
        return $this->handle(function () use ($handler, $request, $uuid): JsonResponse {
            $body = $this->body($request, ['version', 'name', 'description', 'status', 'type']);

            return new JsonResponse($handler(new UpdateItemCommand(
                $uuid,
                (int) $body['version'],
                (string) $body['name'],
                (string) $body['description'],
                (string) $body['status'],
                (string) $body['type'],
            )));
        });
    }
}
