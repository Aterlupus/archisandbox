<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Http\Controller;

use Src\Item\Application\CreateItem\CreateItemCommand;
use Src\Item\Application\CreateItem\CreateItemCommandHandler;
use Src\Shared\Infrastructure\Http\JsonApiControllerTrait;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class CreateItemController
{
    use JsonApiControllerTrait;

    #[Route('/api/v1/aci/items', methods: ['POST'])]
    public function __invoke(Request $request, CreateItemCommandHandler $handler): JsonResponse
    {
        return $this->handle(fn(): JsonResponse => new JsonResponse(
            $handler(new CreateItemCommand(...$this->values($request, ['name', 'description', 'status', 'type']))),
            201,
        ));
    }
}
