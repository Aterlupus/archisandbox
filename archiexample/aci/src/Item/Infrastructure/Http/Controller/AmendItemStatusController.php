<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Http\Controller;

use Src\Item\Application\AmendItemStatus\AmendItemStatusCommand;
use Src\Item\Application\Response\ItemResponse;
use Src\Item\Infrastructure\Http\Request\AmendItemStatusRequest;
use Src\Item\Infrastructure\Http\Response\AmendItemStatusResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class AmendItemStatusController
{
    public function __construct(private CommandBusInterface $commandBus) {}

    #[Route('/api/v1/aci/items/{uuid}/status', methods: ['PATCH'])]
    public function __invoke(string $uuid, Request $httpRequest): JsonResponse
    {
        $request = AmendItemStatusRequest::fromHttp($httpRequest, $uuid);

        /** @var ItemResponse $item */
        $item = $this->commandBus->dispatch(new AmendItemStatusCommand(
            $request->uuid,
            $request->version,
            $request->status,
        ));

        return AmendItemStatusResponse::fromCommandResult($item)->toJsonResponse();
    }
}
