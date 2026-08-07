<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Controller;

use Src\Actor\Application\RemoveActorItemRole\RemoveActorItemRoleCommand;
use Src\Actor\Infrastructure\Http\Request\RemoveActorItemRoleRequest;
use Src\Actor\Infrastructure\Http\Response\RemoveActorItemRoleResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final readonly class RemoveActorItemRoleController
{
    public function __construct(private CommandBusInterface $commandBus) {}

    #[Route('/api/v1/aci/actors/{uuid}/items/{itemUuid}/role', methods: ['DELETE'])]
    public function __invoke(string $uuid, string $itemUuid, Request $httpRequest): JsonResponse
    {
        $request = RemoveActorItemRoleRequest::fromHttp($httpRequest, $uuid, $itemUuid);
        $this->commandBus->dispatch(new RemoveActorItemRoleCommand(
            $request->uuid,
            $request->version,
            $request->itemUuid,
        ));

        return new RemoveActorItemRoleResponse($request->uuid, $request->itemUuid)->toJsonResponse();
    }
}
