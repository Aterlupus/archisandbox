<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Controller;

use Src\Collection\Application\GetCollectionByUuid\GetCollectionByUuidQuery;
use Src\Collection\Application\RemoveItemFromCollection\RemoveItemFromCollectionCommand;
use Src\Collection\Application\Response\CollectionResponse;
use Src\Collection\Infrastructure\Http\Request\RemoveItemFromCollectionRequest;
use Src\Collection\Infrastructure\Http\Response\RemoveItemFromCollectionResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Src\Shared\Application\Bus\QueryBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final readonly class RemoveItemFromCollectionController
{
    public function __construct(
        private CommandBusInterface $commandBus,
        private QueryBusInterface $queryBus,
    ) {}

    #[Route('/api/v1/aci/collections/{uuid}/items/{itemUuid}', methods: ['DELETE'])]
    public function __invoke(string $uuid, string $itemUuid, Request $httpRequest): JsonResponse
    {
        $request = RemoveItemFromCollectionRequest::fromHttp($httpRequest, $uuid, $itemUuid);

        $this->commandBus->dispatch(new RemoveItemFromCollectionCommand(
            $request->uuid,
            $request->version,
            $request->itemUuid,
        ));

        /** @var CollectionResponse $collection */
        $collection = $this->queryBus->dispatch(new GetCollectionByUuidQuery($request->uuid));

        return RemoveItemFromCollectionResponse::fromQueryResult($collection)->toJsonResponse();
    }
}
