<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Controller;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Src\Actor\Application\GetActorItemRoleByActorAndItem\GetActorItemRoleByActorAndItemQuery;
use Src\Actor\Application\Response\ActorItemRoleResponse;
use Src\Actor\Application\SetActorItemRole\SetActorItemRoleCommand;
use Src\Actor\Infrastructure\Http\Request\SetActorItemRoleRequest;
use Src\Actor\Infrastructure\Http\Response\SetActorItemRoleResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Src\Shared\Application\Bus\QueryBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final readonly class SetActorItemRoleController
{
    public function __construct(
        private CommandBusInterface $commandBus,
        private QueryBusInterface $queryBus,
    ) {}

    #[OA\Put(
        operationId: 'setActorItemRole',
        description: 'Sets the role of an actor for a specific item',
        summary: 'Set actor–item role',
        tags: ['Actors'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Actor–item role set',
                content: new OA\JsonContent(ref: new Model(type: SetActorItemRoleResponse::class)),
            ),
            new OA\Response(ref: '#/components/responses/NotFound', response: 404),
            new OA\Response(ref: '#/components/responses/Conflict', response: 409),
            new OA\Response(ref: '#/components/responses/UnprocessableEntity', response: 422),
        ],
    )]
    #[Route('/api/v1/aci/actors/{uuid}/items/{itemUuid}/role', methods: ['PUT'])]
    public function __invoke(
        string $uuid,
        string $itemUuid,
        #[MapRequestPayload(acceptFormat: 'json')] SetActorItemRoleRequest $request,
    ): JsonResponse {
        $this->commandBus->dispatch(SetActorItemRoleCommand::createFromUuidAndItemUuidAndRequest(
            $uuid,
            $itemUuid,
            $request,
        ));

        /** @var ActorItemRoleResponse $actorItemRole */
        $actorItemRole = $this->queryBus->dispatch(new GetActorItemRoleByActorAndItemQuery(
            $uuid,
            $itemUuid,
        ));

        return SetActorItemRoleResponse::fromQueryResult($actorItemRole)->toJsonResponse();
    }
}
