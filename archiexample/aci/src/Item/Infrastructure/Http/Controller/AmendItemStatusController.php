<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Http\Controller;

use Src\Item\Application\AmendItemStatus\AmendItemStatusCommand;
use Src\Item\Application\GetItemByUuid\GetItemByUuidQuery;
use Src\Item\Application\Response\ItemResponse;
use Src\Item\Infrastructure\Http\Request\AmendItemStatusRequest;
use Src\Item\Infrastructure\Http\Response\AmendItemStatusResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Src\Shared\Application\Bus\QueryBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final readonly class AmendItemStatusController
{
    public function __construct(
        private CommandBusInterface $commandBus,
        private QueryBusInterface $queryBus,
    ) {}

    #[Route('/api/v1/aci/items/{uuid}/status', methods: ['PATCH'])]
    public function __invoke(string $uuid, Request $httpRequest): JsonResponse
    {
        $request = AmendItemStatusRequest::fromHttp($httpRequest, $uuid);

        $this->commandBus->dispatch(new AmendItemStatusCommand(
            $request->uuid,
            $request->version,
            $request->status,
        ));

        /** @var ItemResponse $item */
        $item = $this->queryBus->dispatch(new GetItemByUuidQuery($request->uuid));

        return AmendItemStatusResponse::fromQueryResult($item)->toJsonResponse();
    }
}
