<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Http\Controller;

use Src\Item\Application\GetItemByUuid\GetItemByUuidQuery;
use Src\Item\Application\Response\ItemResponse;
use Src\Item\Application\UpdateItem\UpdateItemCommand;
use Src\Item\Infrastructure\Http\Request\UpdateItemRequest;
use Src\Item\Infrastructure\Http\Response\UpdateItemResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Src\Shared\Application\Bus\QueryBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final readonly class UpdateItemController
{
    public function __construct(
        private CommandBusInterface $commandBus,
        private QueryBusInterface $queryBus,
    ) {}

    #[Route('/api/v1/aci/items/{uuid}', methods: ['PATCH'])]
    public function __invoke(string $uuid, Request $httpRequest): JsonResponse
    {
        $request = UpdateItemRequest::fromHttp($httpRequest, $uuid);

        $this->commandBus->dispatch(new UpdateItemCommand(
            $request->uuid,
            $request->version,
            $request->name,
            $request->description,
            $request->status,
            $request->type,
        ));

        /** @var ItemResponse $item */
        $item = $this->queryBus->dispatch(new GetItemByUuidQuery($request->uuid));

        return UpdateItemResponse::fromQueryResult($item)->toJsonResponse();
    }
}
