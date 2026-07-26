<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Controller;

use Src\Actor\Application\CreateActor\CreateActorCommand;
use Src\Actor\Application\CreateActor\CreateActorCommandHandler;
use Src\Shared\Infrastructure\Http\JsonApiControllerTrait;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class CreateActorController
{
    use JsonApiControllerTrait;

    #[Route('/api/v1/aci/actors', methods: ['POST'])]
    public function __invoke(Request $request, CreateActorCommandHandler $handler): JsonResponse
    {
        return $this->handle(function () use ($handler, $request): JsonResponse {
            $body = $this->body($request, ['name', 'description', 'type', 'roles']);

            return new JsonResponse($handler(new CreateActorCommand(
                (string) $body['name'],
                (string) $body['description'],
                (string) $body['type'],
                $this->arrayValue($body, 'roles'),
            )), 201);
        });
    }
}
