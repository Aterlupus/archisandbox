<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Controller;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Src\Actor\Application\GetActorByUuid\GetActorByUuidQuery;
use Src\Actor\Application\Response\ActorResponse;
use Src\Actor\Application\UpdateActor\UpdateActorCommand;
use Src\Actor\Infrastructure\Http\Request\UpdateActorRequest;
use Src\Actor\Infrastructure\Http\Response\UpdateActorResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Src\Shared\Application\Bus\QueryBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final readonly class UpdateActorController
{
    public function __construct(
        private CommandBusInterface $commandBus,
        private QueryBusInterface $queryBus,
    ) {}

    #[OA\Patch(
        operationId: 'updateActor',
        description: 'Updates an existing actor (optimistic concurrency via version)',
        summary: 'Update actor',
        tags: ['Actors'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Actor updated',
                content: new OA\JsonContent(ref: new Model(type: UpdateActorResponse::class)),
            ),
            new OA\Response(ref: '#/components/responses/NotFound', response: 404),
            new OA\Response(ref: '#/components/responses/Conflict', response: 409),
            new OA\Response(ref: '#/components/responses/UnprocessableEntity', response: 422),
        ],
    )]
    #[Route('/api/v1/aci/actors/{uuid}', methods: ['PATCH'])]
    public function __invoke(
        string $uuid,
        #[MapRequestPayload(acceptFormat: 'json')] UpdateActorRequest $request,
    ): JsonResponse {
        $this->commandBus->dispatch(UpdateActorCommand::createFromUuidAndRequest($uuid, $request));

        /** @var ActorResponse $actor */
        $actor = $this->queryBus->dispatch(new GetActorByUuidQuery($uuid));

        return UpdateActorResponse::fromQueryResult($actor)->toJsonResponse();
    }
}
