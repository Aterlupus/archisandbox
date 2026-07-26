<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Controller;

use Src\Collection\Application\RemoveItemFromCollection\RemoveItemFromCollectionCommand;
use Src\Collection\Application\RemoveItemFromCollection\RemoveItemFromCollectionCommandHandler;
use Src\Shared\Infrastructure\Http\JsonApiControllerTrait;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class RemoveItemFromCollectionController
{
    use JsonApiControllerTrait;

    #[Route('/api/v1/aci/collections/{uuid}/items/{itemUuid}', methods: ['DELETE'])]
    public function __invoke(
        string $uuid,
        string $itemUuid,
        Request $request,
        RemoveItemFromCollectionCommandHandler $handler,
    ): JsonResponse {
        return $this->handle(function () use ($handler, $itemUuid, $request, $uuid): JsonResponse {
            $body = $this->body($request, ['version']);

            return new JsonResponse($handler(new RemoveItemFromCollectionCommand(
                $uuid,
                (int) $body['version'],
                $itemUuid,
            )));
        });
    }
}
