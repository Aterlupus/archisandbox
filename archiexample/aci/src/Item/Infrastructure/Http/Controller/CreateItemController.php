<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Http\Controller;

use Src\Item\Application\CreateItem\CreateItemCommand;
use Src\Item\Application\Response\ItemResponse;
use Src\Item\Infrastructure\Http\Request\CreateItemRequest;
use Src\Item\Infrastructure\Http\Response\CreateItemResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class CreateItemController
{
    public function __construct(private CommandBusInterface $commandBus) {}

    #[Route('/api/v1/aci/items', methods: ['POST'])]
    public function __invoke(Request $httpRequest): JsonResponse
    {
        $request = CreateItemRequest::fromHttp($httpRequest);

        /** @var ItemResponse $item */
        $item = $this->commandBus->dispatch(new CreateItemCommand(
            $request->name,
            $request->description,
            $request->status,
            $request->type,
        ));

        return CreateItemResponse::fromCommandResult($item)->toJsonResponse();
    }
}
