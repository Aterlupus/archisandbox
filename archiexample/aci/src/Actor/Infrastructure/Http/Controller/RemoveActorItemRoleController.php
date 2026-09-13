<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Controller;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Src\Actor\Application\RemoveActorItemRole\RemoveActorItemRoleCommand;
use Src\Actor\Infrastructure\Http\Request\RemoveActorItemRoleRequest;
use Src\Actor\Infrastructure\Http\Response\RemoveActorItemRoleResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final readonly class RemoveActorItemRoleController
{
    public function __construct(private CommandBusInterface $commandBus) {}

    #[OA\Delete(
        operationId: 'removeActorItemRole',
        description: 'Removes the role of an actor for a specific item',
        summary: 'Remove actor–item role',
        tags: ['Actors'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Actor–item role removed',
                content: new OA\JsonContent(ref: new Model(type: RemoveActorItemRoleResponse::class)),
            ),
            new OA\Response(ref: '#/components/responses/NotFound', response: 404),
            new OA\Response(ref: '#/components/responses/Conflict', response: 409),
            new OA\Response(ref: '#/components/responses/UnprocessableEntity', response: 422),
        ],
    )]
    #[Route('/api/v1/aci/actors/{uuid}/items/{itemUuid}/role', methods: ['DELETE'])]
    public function __invoke(
        string $uuid,
        string $itemUuid,
        #[MapRequestPayload(acceptFormat: 'json')] RemoveActorItemRoleRequest $request,
    ): JsonResponse {
        $this->commandBus->dispatch(RemoveActorItemRoleCommand::createFromUuidAndItemUuidAndRequest(
            $uuid,
            $itemUuid,
            $request,
        ));

        return new RemoveActorItemRoleResponse($uuid, $itemUuid)->toJsonResponse();
    }
}
