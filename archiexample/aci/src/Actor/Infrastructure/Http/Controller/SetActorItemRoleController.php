<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Controller;

use Src\Actor\Application\GetActorItemRoleByActorAndItem\GetActorItemRoleByActorAndItemQuery;
use Src\Actor\Application\Response\ActorItemRoleResponse;
use Src\Actor\Application\SetActorItemRole\SetActorItemRoleCommand;
use Src\Actor\Infrastructure\Http\Request\SetActorItemRoleRequest;
use Src\Actor\Infrastructure\Http\Response\SetActorItemRoleResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Src\Shared\Application\Bus\QueryBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final readonly class SetActorItemRoleController
{
    public function __construct(
        private CommandBusInterface $commandBus,
        private QueryBusInterface $queryBus,
    ) {}

    #[Route('/api/v1/aci/actors/{uuid}/items/{itemUuid}/role', methods: ['PUT'])]
    public function __invoke(string $uuid, string $itemUuid, Request $httpRequest): JsonResponse
    {
        $request = SetActorItemRoleRequest::fromHttp($httpRequest, $uuid, $itemUuid);

        $this->commandBus->dispatch(new SetActorItemRoleCommand(
            $request->uuid,
            $request->version,
            $request->itemUuid,
            $request->role,
        ));

        /** @var ActorItemRoleResponse $actorItemRole */
        $actorItemRole = $this->queryBus->dispatch(new GetActorItemRoleByActorAndItemQuery(
            $request->uuid,
            $request->itemUuid,
        ));

        return SetActorItemRoleResponse::fromQueryResult($actorItemRole)->toJsonResponse();
    }
}
