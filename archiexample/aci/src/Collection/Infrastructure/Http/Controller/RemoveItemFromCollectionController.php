<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Controller;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Src\Collection\Application\GetCollectionByUuid\GetCollectionByUuidQuery;
use Src\Collection\Application\RemoveItemFromCollection\RemoveItemFromCollectionCommand;
use Src\Collection\Application\Response\CollectionResponse;
use Src\Collection\Infrastructure\Http\Request\RemoveItemFromCollectionRequest;
use Src\Collection\Infrastructure\Http\Response\RemoveItemFromCollectionResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Src\Shared\Application\Bus\QueryBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final readonly class RemoveItemFromCollectionController
{
    public function __construct(
        private CommandBusInterface $commandBus,
        private QueryBusInterface $queryBus,
    ) {}

    #[OA\Delete(
        operationId: 'removeItemFromCollection',
        description: 'Removes an item from a collection',
        summary: 'Remove item from collection',
        tags: ['Collections'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Item removed from collection',
                content: new OA\JsonContent(ref: new Model(type: RemoveItemFromCollectionResponse::class)),
            ),
            new OA\Response(ref: '#/components/responses/NotFound', response: 404),
            new OA\Response(ref: '#/components/responses/Conflict', response: 409),
            new OA\Response(ref: '#/components/responses/UnprocessableEntity', response: 422),
        ],
    )]
    #[Route('/api/v1/aci/collections/{uuid}/items/{itemUuid}', methods: ['DELETE'])]
    public function __invoke(
        string $uuid,
        string $itemUuid,
        #[MapRequestPayload(acceptFormat: 'json')] RemoveItemFromCollectionRequest $request,
    ): JsonResponse {
        $this->commandBus->dispatch(RemoveItemFromCollectionCommand::createFromUuidAndItemUuidAndRequest(
            $uuid,
            $itemUuid,
            $request,
        ));

        /** @var CollectionResponse $collection */
        $collection = $this->queryBus->dispatch(new GetCollectionByUuidQuery($uuid));

        return RemoveItemFromCollectionResponse::fromQueryResult($collection)->toJsonResponse();
    }
}
