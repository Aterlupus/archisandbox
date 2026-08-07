<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Http\Controller;

use Src\Item\Application\DeleteItem\DeleteItemCommand;
use Src\Item\Infrastructure\Http\Request\DeleteItemRequest;
use Src\Item\Infrastructure\Http\Response\DeleteItemResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final readonly class DeleteItemController
{
    public function __construct(private CommandBusInterface $commandBus) {}

    #[Route('/api/v1/aci/items/{uuid}', methods: ['DELETE'])]
    public function __invoke(string $uuid, Request $httpRequest): JsonResponse
    {
        $request = DeleteItemRequest::fromHttp($httpRequest, $uuid);
        $this->commandBus->dispatch(new DeleteItemCommand($request->uuid, $request->version));

        return new DeleteItemResponse($request->uuid)->toJsonResponse();
    }
}
