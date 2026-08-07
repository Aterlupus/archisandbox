<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Controller;

use Src\Actor\Application\GetActorByUuid\GetActorByUuidQuery;
use Src\Actor\Application\Response\ActorResponse;
use Src\Actor\Application\UpdateActor\UpdateActorCommand;
use Src\Actor\Infrastructure\Http\Request\UpdateActorRequest;
use Src\Actor\Infrastructure\Http\Response\UpdateActorResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Src\Shared\Application\Bus\QueryBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final readonly class UpdateActorController
{
    public function __construct(
        private CommandBusInterface $commandBus,
        private QueryBusInterface $queryBus,
    ) {}

    #[Route('/api/v1/aci/actors/{uuid}', methods: ['PATCH'])]
    public function __invoke(string $uuid, Request $httpRequest): JsonResponse
    {
        $request = UpdateActorRequest::fromHttp($httpRequest, $uuid);

        $this->commandBus->dispatch(new UpdateActorCommand(
            $request->uuid,
            $request->version,
            $request->name,
            $request->description,
            $request->type,
            $request->roles,
        ));

        /** @var ActorResponse $actor */
        $actor = $this->queryBus->dispatch(new GetActorByUuidQuery($request->uuid));

        return UpdateActorResponse::fromQueryResult($actor)->toJsonResponse();
    }
}
