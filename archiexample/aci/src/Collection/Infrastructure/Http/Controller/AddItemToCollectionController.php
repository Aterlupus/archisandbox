<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Controller;

use Src\Collection\Application\AddItemToCollection\AddItemToCollectionCommand;
use Src\Collection\Application\AddItemToCollection\AddItemToCollectionCommandHandler;
use Src\Shared\Infrastructure\Http\JsonApiControllerTrait;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class AddItemToCollectionController
{
    use JsonApiControllerTrait;

    #[Route('/api/v1/aci/collections/{uuid}/items', methods: ['POST'])]
    public function __invoke(string $uuid, Request $request, AddItemToCollectionCommandHandler $handler): JsonResponse
    {
        return $this->handle(function () use ($handler, $request, $uuid): JsonResponse {
            $body = $this->body($request, ['version', 'itemUuid']);

            return new JsonResponse($handler(new AddItemToCollectionCommand(
                $uuid,
                (int) $body['version'],
                (string) $body['itemUuid'],
            )));
        });
    }
}
