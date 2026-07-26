<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Http\Controller;

use Src\Item\Application\DeleteItem\DeleteItemCommand;
use Src\Item\Application\DeleteItem\DeleteItemCommandHandler;
use Src\Shared\Infrastructure\Http\JsonApiControllerTrait;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class DeleteItemController
{
    use JsonApiControllerTrait;

    #[Route('/api/v1/aci/items/{uuid}', methods: ['DELETE'])]
    public function __invoke(string $uuid, Request $request, DeleteItemCommandHandler $handler): JsonResponse
    {
        return $this->handle(function () use ($handler, $request, $uuid): JsonResponse {
            $body = $this->body($request, ['version']);
            $handler(new DeleteItemCommand($uuid, (int) $body['version']));

            return new JsonResponse(['uuid' => $uuid]);
        });
    }
}
