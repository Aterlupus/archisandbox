<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Controller;

use Src\Collection\Application\CreateCollection\CreateCollectionCommand;
use Src\Collection\Application\CreateCollection\CreateCollectionCommandHandler;
use Src\Shared\Infrastructure\Http\JsonApiControllerTrait;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class CreateCollectionController
{
    use JsonApiControllerTrait;

    #[Route('/api/v1/aci/collections', methods: ['POST'])]
    public function __invoke(Request $request, CreateCollectionCommandHandler $handler): JsonResponse
    {
        return $this->handle(fn(): JsonResponse => new JsonResponse(
            $handler(new CreateCollectionCommand(...$this->values($request, ['name', 'description']))),
            201,
        ));
    }
}
