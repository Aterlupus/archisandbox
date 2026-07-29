<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Controller;

use Src\Actor\Application\CreateActor\CreateActorCommand;
use Src\Actor\Application\Response\ActorResponse;
use Src\Actor\Infrastructure\Http\Request\CreateActorRequest;
use Src\Actor\Infrastructure\Http\Response\CreateActorResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class CreateActorController
{
    public function __construct(private CommandBusInterface $commandBus) {}

    #[Route('/api/v1/aci/actors', methods: ['POST'])]
    public function __invoke(Request $httpRequest): JsonResponse
    {
        $request = CreateActorRequest::fromHttp($httpRequest);

        /** @var ActorResponse $actor */
        $actor = $this->commandBus->dispatch(new CreateActorCommand(
            $request->name,
            $request->description,
            $request->type,
            $request->roles,
        ));

        return CreateActorResponse::fromCommandResult($actor)->toJsonResponse();
    }
}
