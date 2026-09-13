<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Controller;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Src\Collection\Application\AddItemToCollection\AddItemToCollectionCommand;
use Src\Collection\Application\GetCollectionByUuid\GetCollectionByUuidQuery;
use Src\Collection\Application\Response\CollectionResponse;
use Src\Collection\Infrastructure\Http\Request\AddItemToCollectionRequest;
use Src\Collection\Infrastructure\Http\Response\AddItemToCollectionResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Src\Shared\Application\Bus\QueryBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final readonly class AddItemToCollectionController
{
    public function __construct(
        private CommandBusInterface $commandBus,
        private QueryBusInterface $queryBus,
    ) {}

    #[OA\Post(
        operationId: 'addItemToCollection',
        description: 'Adds an item to a collection',
        summary: 'Add item to collection',
        tags: ['Collections'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Item added to collection',
                content: new OA\JsonContent(ref: new Model(type: AddItemToCollectionResponse::class)),
            ),
            new OA\Response(ref: '#/components/responses/NotFound', response: 404),
            new OA\Response(ref: '#/components/responses/Conflict', response: 409),
            new OA\Response(ref: '#/components/responses/UnprocessableEntity', response: 422),
        ],
    )]
    #[Route('/api/v1/aci/collections/{uuid}/items', methods: ['POST'])]
    public function __invoke(
        string $uuid,
        #[MapRequestPayload(acceptFormat: 'json')] AddItemToCollectionRequest $request,
    ): JsonResponse {
        $this->commandBus->dispatch(AddItemToCollectionCommand::createFromUuidAndRequest($uuid, $request));

        /** @var CollectionResponse $collection */
        $collection = $this->queryBus->dispatch(new GetCollectionByUuidQuery($uuid));

        return AddItemToCollectionResponse::fromQueryResult($collection)->toJsonResponse();
    }
}
