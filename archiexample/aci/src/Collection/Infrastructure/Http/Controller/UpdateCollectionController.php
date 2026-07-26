<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Controller;

use Src\Collection\Application\UpdateCollection\UpdateCollectionCommand;
use Src\Collection\Application\UpdateCollection\UpdateCollectionCommandHandler;
use Src\Shared\Infrastructure\Http\JsonApiControllerTrait;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class UpdateCollectionController
{
    use JsonApiControllerTrait;

    #[Route('/api/v1/aci/collections/{uuid}', methods: ['PATCH'])]
    public function __invoke(string $uuid, Request $request, UpdateCollectionCommandHandler $handler): JsonResponse
    {
        return $this->handle(function () use ($handler, $request, $uuid): JsonResponse {
            $body = $this->body($request, ['version', 'name', 'description']);

            return new JsonResponse($handler(new UpdateCollectionCommand(
                $uuid,
                (int) $body['version'],
                (string) $body['name'],
                (string) $body['description'],
            )));
        });
    }
}
