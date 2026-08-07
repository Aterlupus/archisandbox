<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Controller;

use Src\Collection\Application\DeleteCollection\DeleteCollectionCommand;
use Src\Collection\Infrastructure\Http\Request\DeleteCollectionRequest;
use Src\Collection\Infrastructure\Http\Response\DeleteCollectionResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final readonly class DeleteCollectionController
{
    public function __construct(private CommandBusInterface $commandBus) {}

    #[Route('/api/v1/aci/collections/{uuid}', methods: ['DELETE'])]
    public function __invoke(string $uuid, Request $httpRequest): JsonResponse
    {
        $request = DeleteCollectionRequest::fromHttp($httpRequest, $uuid);
        $this->commandBus->dispatch(new DeleteCollectionCommand($request->uuid, $request->version));

        return new DeleteCollectionResponse($request->uuid)->toJsonResponse();
    }
}
