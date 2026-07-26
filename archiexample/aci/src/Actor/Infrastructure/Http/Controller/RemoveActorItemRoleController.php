<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Controller;

use Src\Actor\Application\RemoveActorItemRole\RemoveActorItemRoleCommand;
use Src\Actor\Application\RemoveActorItemRole\RemoveActorItemRoleCommandHandler;
use Src\Shared\Infrastructure\Http\JsonApiControllerTrait;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class RemoveActorItemRoleController
{
    use JsonApiControllerTrait;

    #[Route('/api/v1/aci/actors/{uuid}/items/{itemUuid}/role', methods: ['DELETE'])]
    public function __invoke(
        string $uuid,
        string $itemUuid,
        Request $request,
        RemoveActorItemRoleCommandHandler $handler,
    ): JsonResponse {
        return $this->handle(function () use ($handler, $itemUuid, $request, $uuid): JsonResponse {
            $body = $this->body($request, ['version']);
            $handler(new RemoveActorItemRoleCommand($uuid, (int) $body['version'], $itemUuid));

            return new JsonResponse(['actorUuid' => $uuid, 'itemUuid' => $itemUuid]);
        });
    }
}
