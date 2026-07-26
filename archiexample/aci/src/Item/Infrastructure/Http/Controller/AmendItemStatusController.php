<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Http\Controller;

use Src\Item\Application\AmendItemStatus\AmendItemStatusCommand;
use Src\Item\Application\AmendItemStatus\AmendItemStatusCommandHandler;
use Src\Shared\Infrastructure\Http\JsonApiControllerTrait;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class AmendItemStatusController
{
    use JsonApiControllerTrait;

    #[Route('/api/v1/aci/items/{uuid}/status', methods: ['PATCH'])]
    public function __invoke(string $uuid, Request $request, AmendItemStatusCommandHandler $handler): JsonResponse
    {
        return $this->handle(function () use ($handler, $request, $uuid): JsonResponse {
            $body = $this->body($request, ['version', 'status']);

            return new JsonResponse($handler(new AmendItemStatusCommand(
                $uuid,
                (int) $body['version'],
                (string) $body['status'],
            )));
        });
    }
}
