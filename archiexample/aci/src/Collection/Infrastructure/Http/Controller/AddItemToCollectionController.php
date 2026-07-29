<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Controller;

use Src\Collection\Application\AddItemToCollection\AddItemToCollectionCommand;
use Src\Collection\Application\Response\CollectionResponse;
use Src\Collection\Infrastructure\Http\Request\AddItemToCollectionRequest;
use Src\Collection\Infrastructure\Http\Response\AddItemToCollectionResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class AddItemToCollectionController
{
    public function __construct(private CommandBusInterface $commandBus) {}

    #[Route('/api/v1/aci/collections/{uuid}/items', methods: ['POST'])]
    public function __invoke(string $uuid, Request $httpRequest): JsonResponse
    {
        $request = AddItemToCollectionRequest::fromHttp($httpRequest, $uuid);

        /** @var CollectionResponse $collection */
        $collection = $this->commandBus->dispatch(new AddItemToCollectionCommand(
            $request->uuid,
            $request->version,
            $request->itemUuid,
        ));

        return AddItemToCollectionResponse::fromCommandResult($collection)->toJsonResponse();
    }
}
