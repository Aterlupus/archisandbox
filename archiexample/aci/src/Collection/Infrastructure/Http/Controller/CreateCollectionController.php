<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Controller;

use Src\Collection\Application\CreateCollection\CreateCollectionCommand;
use Src\Collection\Application\GetCollectionByUuid\GetCollectionByUuidQuery;
use Src\Collection\Application\Response\CollectionResponse;
use Src\Collection\Infrastructure\Http\Request\CreateCollectionRequest;
use Src\Collection\Infrastructure\Http\Response\CreateCollectionResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Src\Shared\Application\Bus\QueryBusInterface;
use Src\Shared\Domain\UuidGenerator;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final readonly class CreateCollectionController
{
    public function __construct(
        private CommandBusInterface $commandBus,
        private QueryBusInterface $queryBus,
    ) {}

    #[Route('/api/v1/aci/collections', methods: ['POST'])]
    public function __invoke(Request $httpRequest): JsonResponse
    {
        $request = CreateCollectionRequest::fromHttp($httpRequest);
        $uuid = UuidGenerator::generate();

        $this->commandBus->dispatch(new CreateCollectionCommand(
            $uuid,
            $request->name,
            $request->description,
        ));

        /** @var CollectionResponse $collection */
        $collection = $this->queryBus->dispatch(new GetCollectionByUuidQuery($uuid));

        return CreateCollectionResponse::fromQueryResult($collection)->toJsonResponse();
    }
}
