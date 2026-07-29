<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Http\Controller;

use Src\Item\Application\Response\ItemResponse;
use Src\Item\Application\UpdateItem\UpdateItemCommand;
use Src\Item\Infrastructure\Http\Request\UpdateItemRequest;
use Src\Item\Infrastructure\Http\Response\UpdateItemResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class UpdateItemController
{
    public function __construct(private CommandBusInterface $commandBus) {}

    #[Route('/api/v1/aci/items/{uuid}', methods: ['PATCH'])]
    public function __invoke(string $uuid, Request $httpRequest): JsonResponse
    {
        $request = UpdateItemRequest::fromHttp($httpRequest, $uuid);

        /** @var ItemResponse $item */
        $item = $this->commandBus->dispatch(new UpdateItemCommand(
            $request->uuid,
            $request->version,
            $request->name,
            $request->description,
            $request->status,
            $request->type,
        ));

        return UpdateItemResponse::fromCommandResult($item)->toJsonResponse();
    }
}
