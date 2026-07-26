<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Controller;

use Src\Actor\Application\UpdateActor\UpdateActorCommand;
use Src\Actor\Application\UpdateActor\UpdateActorCommandHandler;
use Src\Shared\Infrastructure\Http\JsonApiControllerTrait;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class UpdateActorController
{
    use JsonApiControllerTrait;

    #[Route('/api/v1/aci/actors/{uuid}', methods: ['PATCH'])]
    public function __invoke(string $uuid, Request $request, UpdateActorCommandHandler $handler): JsonResponse
    {
        return $this->handle(function () use ($handler, $request, $uuid): JsonResponse {
            $body = $this->body($request, ['version', 'name', 'description', 'type', 'roles']);

            return new JsonResponse($handler(new UpdateActorCommand(
                $uuid,
                (int) $body['version'],
                (string) $body['name'],
                (string) $body['description'],
                (string) $body['type'],
                $this->arrayValue($body, 'roles'),
            )));
        });
    }
}
