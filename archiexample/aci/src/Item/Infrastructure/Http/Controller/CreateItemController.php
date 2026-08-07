<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Http\Controller;

use Src\Item\Application\CreateItem\CreateItemCommand;
use Src\Item\Application\GetItemByUuid\GetItemByUuidQuery;
use Src\Item\Application\Response\ItemResponse;
use Src\Item\Infrastructure\Http\Request\CreateItemRequest;
use Src\Item\Infrastructure\Http\Response\CreateItemResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Src\Shared\Application\Bus\QueryBusInterface;
use Src\Shared\Domain\UuidGenerator;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final readonly class CreateItemController
{
    public function __construct(
        private CommandBusInterface $commandBus,
        private QueryBusInterface $queryBus,
    ) {}

    #[Route('/api/v1/aci/items', methods: ['POST'])]
    public function __invoke(Request $httpRequest): JsonResponse
    {
        $request = CreateItemRequest::fromHttp($httpRequest);
        $uuid = UuidGenerator::generate();

        $this->commandBus->dispatch(new CreateItemCommand(
            $uuid,
            $request->name,
            $request->description,
            $request->status,
            $request->type,
        ));

        /** @var ItemResponse $item */
        $item = $this->queryBus->dispatch(new GetItemByUuidQuery($uuid));

        return CreateItemResponse::fromQueryResult($item)->toJsonResponse();
    }
}
