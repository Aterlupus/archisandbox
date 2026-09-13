<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Controller;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Src\Actor\Application\CreateActor\CreateActorCommand;
use Src\Actor\Application\GetActorByUuid\GetActorByUuidQuery;
use Src\Actor\Application\Response\ActorResponse;
use Src\Actor\Infrastructure\Http\Request\CreateActorRequest;
use Src\Actor\Infrastructure\Http\Response\CreateActorResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Src\Shared\Application\Bus\QueryBusInterface;
use Src\Shared\Domain\UuidGenerator;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final readonly class CreateActorController
{
    public function __construct(
        private CommandBusInterface $commandBus,
        private QueryBusInterface $queryBus,
    ) {}

    #[OA\Post(
        operationId: 'createActor',
        description: 'Creates a new actor',
        summary: 'Create actor',
        tags: ['Actors'],
        responses: [
            new OA\Response(
                response: 201,
                description: 'Actor created',
                content: new OA\JsonContent(ref: new Model(type: CreateActorResponse::class)),
            ),
            new OA\Response(ref: '#/components/responses/UnprocessableEntity', response: 422),
        ],
    )]
    #[Route('/api/v1/aci/actors', methods: ['POST'])]
    public function __invoke(#[MapRequestPayload(acceptFormat: 'json')] CreateActorRequest $request): JsonResponse
    {
        $uuid = UuidGenerator::generate();

        $this->commandBus->dispatch(CreateActorCommand::createFromUuidAndRequest($uuid, $request));

        /** @var ActorResponse $actor */
        $actor = $this->queryBus->dispatch(new GetActorByUuidQuery($uuid));

        return CreateActorResponse::fromQueryResult($actor)->toJsonResponse();
    }
}
