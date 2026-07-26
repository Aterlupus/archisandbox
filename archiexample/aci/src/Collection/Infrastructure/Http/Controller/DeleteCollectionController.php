<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Controller;

use Src\Collection\Application\DeleteCollection\DeleteCollectionCommand;
use Src\Collection\Application\DeleteCollection\DeleteCollectionCommandHandler;
use Src\Shared\Infrastructure\Http\JsonApiControllerTrait;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class DeleteCollectionController
{
    use JsonApiControllerTrait;

    #[Route('/api/v1/aci/collections/{uuid}', methods: ['DELETE'])]
    public function __invoke(string $uuid, Request $request, DeleteCollectionCommandHandler $handler): JsonResponse
    {
        return $this->handle(function () use ($handler, $request, $uuid): JsonResponse {
            $body = $this->body($request, ['version']);
            $handler(new DeleteCollectionCommand($uuid, (int) $body['version']));

            return new JsonResponse(['uuid' => $uuid]);
        });
    }
}
