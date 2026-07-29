<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Controller;

use Src\Collection\Application\Response\CollectionResponse;
use Src\Collection\Application\UpdateCollection\UpdateCollectionCommand;
use Src\Collection\Infrastructure\Http\Request\UpdateCollectionRequest;
use Src\Collection\Infrastructure\Http\Response\UpdateCollectionResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class UpdateCollectionController
{
    public function __construct(private CommandBusInterface $commandBus) {}

    #[Route('/api/v1/aci/collections/{uuid}', methods: ['PATCH'])]
    public function __invoke(string $uuid, Request $httpRequest): JsonResponse
    {
        $request = UpdateCollectionRequest::fromHttp($httpRequest, $uuid);

        /** @var CollectionResponse $collection */
        $collection = $this->commandBus->dispatch(new UpdateCollectionCommand(
            $request->uuid,
            $request->version,
            $request->name,
            $request->description,
        ));

        return UpdateCollectionResponse::fromCommandResult($collection)->toJsonResponse();
    }
}
