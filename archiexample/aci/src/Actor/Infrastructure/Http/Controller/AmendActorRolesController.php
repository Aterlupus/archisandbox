<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Controller;

use Src\Actor\Application\AmendActorRoles\AmendActorRolesCommand;
use Src\Actor\Application\AmendActorRoles\AmendActorRolesCommandHandler;
use Src\Shared\Infrastructure\Http\JsonApiControllerTrait;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class AmendActorRolesController
{
    use JsonApiControllerTrait;

    #[Route('/api/v1/aci/actors/{uuid}/roles', methods: ['PATCH'])]
    public function __invoke(string $uuid, Request $request, AmendActorRolesCommandHandler $handler): JsonResponse
    {
        return $this->handle(function () use ($handler, $request, $uuid): JsonResponse {
            $body = $this->body($request, ['version', 'roles']);

            return new JsonResponse($handler(new AmendActorRolesCommand(
                $uuid,
                (int) $body['version'],
                $this->arrayValue($body, 'roles'),
            )));
        });
    }
}
