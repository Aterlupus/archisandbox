<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Controller;

use Src\Actor\Application\SetActorItemRole\SetActorItemRoleCommand;
use Src\Actor\Application\SetActorItemRole\SetActorItemRoleCommandHandler;
use Src\Shared\Infrastructure\Http\JsonApiControllerTrait;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class SetActorItemRoleController
{
    use JsonApiControllerTrait;

    #[Route('/api/v1/aci/actors/{uuid}/items/{itemUuid}/role', methods: ['PUT'])]
    public function __invoke(
        string $uuid,
        string $itemUuid,
        Request $request,
        SetActorItemRoleCommandHandler $handler,
    ): JsonResponse {
        return $this->handle(function () use ($handler, $itemUuid, $request, $uuid): JsonResponse {
            $body = $this->body($request, ['version', 'role']);

            return new JsonResponse($handler(new SetActorItemRoleCommand(
                $uuid,
                (int) $body['version'],
                $itemUuid,
                (string) $body['role'],
            )));
        });
    }
}
