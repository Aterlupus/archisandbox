<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Controller;

use Src\Actor\Application\AmendActorRoles\AmendActorRolesCommand;
use Src\Actor\Application\Response\ActorResponse;
use Src\Actor\Infrastructure\Http\Request\AmendActorRolesRequest;
use Src\Actor\Infrastructure\Http\Response\AmendActorRolesResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class AmendActorRolesController
{
    public function __construct(private CommandBusInterface $commandBus) {}

    #[Route('/api/v1/aci/actors/{uuid}/roles', methods: ['PATCH'])]
    public function __invoke(string $uuid, Request $httpRequest): JsonResponse
    {
        $request = AmendActorRolesRequest::fromHttp($httpRequest, $uuid);

        /** @var ActorResponse $actor */
        $actor = $this->commandBus->dispatch(new AmendActorRolesCommand(
            $request->uuid,
            $request->version,
            $request->roles,
        ));

        return AmendActorRolesResponse::fromCommandResult($actor)->toJsonResponse();
    }
}
