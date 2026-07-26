<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Controller;

use Src\Actor\Application\DeleteActor\DeleteActorCommand;
use Src\Actor\Application\DeleteActor\DeleteActorCommandHandler;
use Src\Shared\Infrastructure\Http\JsonApiControllerTrait;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class DeleteActorController
{
    use JsonApiControllerTrait;

    #[Route('/api/v1/aci/actors/{uuid}', methods: ['DELETE'])]
    public function __invoke(string $uuid, Request $request, DeleteActorCommandHandler $handler): JsonResponse
    {
        return $this->handle(function () use ($handler, $request, $uuid): JsonResponse {
            $body = $this->body($request, ['version']);
            $handler(new DeleteActorCommand($uuid, (int) $body['version']));

            return new JsonResponse(['uuid' => $uuid]);
        });
    }
}
