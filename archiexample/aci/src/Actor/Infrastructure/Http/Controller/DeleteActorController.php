<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Controller;

use Src\Actor\Application\DeleteActor\DeleteActorCommand;
use Src\Actor\Infrastructure\Http\Request\DeleteActorRequest;
use Src\Actor\Infrastructure\Http\Response\DeleteActorResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final readonly class DeleteActorController
{
    public function __construct(private CommandBusInterface $commandBus) {}

    #[Route('/api/v1/aci/actors/{uuid}', methods: ['DELETE'])]
    public function __invoke(string $uuid, Request $httpRequest): JsonResponse
    {
        $request = DeleteActorRequest::fromHttp($httpRequest, $uuid);
        $this->commandBus->dispatch(new DeleteActorCommand($request->uuid, $request->version));

        return new DeleteActorResponse($request->uuid)->toJsonResponse();
    }
}
