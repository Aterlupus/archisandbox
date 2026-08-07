<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Controller;

use Src\Collection\Application\AddItemToCollection\AddItemToCollectionCommand;
use Src\Collection\Application\GetCollectionByUuid\GetCollectionByUuidQuery;
use Src\Collection\Application\Response\CollectionResponse;
use Src\Collection\Infrastructure\Http\Request\AddItemToCollectionRequest;
use Src\Collection\Infrastructure\Http\Response\AddItemToCollectionResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Src\Shared\Application\Bus\QueryBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final readonly class AddItemToCollectionController
{
    public function __construct(
        private CommandBusInterface $commandBus,
        private QueryBusInterface $queryBus,
    ) {}

    #[Route('/api/v1/aci/collections/{uuid}/items', methods: ['POST'])]
    public function __invoke(string $uuid, Request $httpRequest): JsonResponse
    {
        $request = AddItemToCollectionRequest::fromHttp($httpRequest, $uuid);

        $this->commandBus->dispatch(new AddItemToCollectionCommand(
            $request->uuid,
            $request->version,
            $request->itemUuid,
        ));

        /** @var CollectionResponse $collection */
        $collection = $this->queryBus->dispatch(new GetCollectionByUuidQuery($request->uuid));

        return AddItemToCollectionResponse::fromQueryResult($collection)->toJsonResponse();
    }
}
