<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Controller;

use Src\Actor\Application\CreateActor\CreateActorCommand;
use Src\Actor\Application\GetActorByUuid\GetActorByUuidQuery;
use Src\Actor\Application\Response\ActorResponse;
use Src\Actor\Infrastructure\Http\Request\CreateActorRequest;
use Src\Actor\Infrastructure\Http\Response\CreateActorResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Src\Shared\Application\Bus\QueryBusInterface;
use Src\Shared\Domain\UuidGenerator;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final readonly class CreateActorController
{
    public function __construct(
        private CommandBusInterface $commandBus,
        private QueryBusInterface $queryBus,
    ) {}

    #[Route('/api/v1/aci/actors', methods: ['POST'])]
    public function __invoke(Request $httpRequest): JsonResponse
    {
        $request = CreateActorRequest::fromHttp($httpRequest);
        $uuid = UuidGenerator::generate();

        $this->commandBus->dispatch(new CreateActorCommand(
            $uuid,
            $request->name,
            $request->description,
            $request->type,
            $request->roles,
        ));

        /** @var ActorResponse $actor */
        $actor = $this->queryBus->dispatch(new GetActorByUuidQuery($uuid));

        return CreateActorResponse::fromQueryResult($actor)->toJsonResponse();
    }
}
