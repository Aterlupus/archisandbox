<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Controller;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Src\Actor\Application\AmendActorRoles\AmendActorRolesCommand;
use Src\Actor\Application\GetActorByUuid\GetActorByUuidQuery;
use Src\Actor\Application\Response\ActorResponse;
use Src\Actor\Infrastructure\Http\Request\AmendActorRolesRequest;
use Src\Actor\Infrastructure\Http\Response\AmendActorRolesResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Src\Shared\Application\Bus\QueryBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final readonly class AmendActorRolesController
{
    public function __construct(
        private CommandBusInterface $commandBus,
        private QueryBusInterface $queryBus,
    ) {}

    #[OA\Patch(
        operationId: 'amendActorRoles',
        description: 'Replaces the roles list on an actor',
        summary: 'Amend actor roles',
        tags: ['Actors'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Actor roles amended',
                content: new OA\JsonContent(ref: new Model(type: AmendActorRolesResponse::class)),
            ),
            new OA\Response(ref: '#/components/responses/NotFound', response: 404),
            new OA\Response(ref: '#/components/responses/Conflict', response: 409),
            new OA\Response(ref: '#/components/responses/UnprocessableEntity', response: 422),
        ],
    )]
    #[Route('/api/v1/aci/actors/{uuid}/roles', methods: ['PATCH'])]
    public function __invoke(
        string $uuid,
        #[MapRequestPayload(acceptFormat: 'json')] AmendActorRolesRequest $request,
    ): JsonResponse {
        $this->commandBus->dispatch(AmendActorRolesCommand::createFromUuidAndRequest($uuid, $request));

        /** @var ActorResponse $actor */
        $actor = $this->queryBus->dispatch(new GetActorByUuidQuery($uuid));

        return AmendActorRolesResponse::fromQueryResult($actor)->toJsonResponse();
    }
}
