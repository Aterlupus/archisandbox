<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Controller;

use Src\Collection\Application\CreateCollection\CreateCollectionCommand;
use Src\Collection\Application\Response\CollectionResponse;
use Src\Collection\Infrastructure\Http\Request\CreateCollectionRequest;
use Src\Collection\Infrastructure\Http\Response\CreateCollectionResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class CreateCollectionController
{
    public function __construct(private CommandBusInterface $commandBus) {}

    #[Route('/api/v1/aci/collections', methods: ['POST'])]
    public function __invoke(Request $httpRequest): JsonResponse
    {
        $request = CreateCollectionRequest::fromHttp($httpRequest);

        /** @var CollectionResponse $collection */
        $collection = $this->commandBus->dispatch(new CreateCollectionCommand(
            $request->name,
            $request->description,
        ));

        return CreateCollectionResponse::fromCommandResult($collection)->toJsonResponse();
    }
}
