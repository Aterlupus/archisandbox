<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Http\Controller;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Src\Item\Application\GetItemByUuid\GetItemByUuidQuery;
use Src\Item\Application\Response\ItemResponse;
use Src\Item\Application\UpdateItem\UpdateItemCommand;
use Src\Item\Infrastructure\Http\Request\UpdateItemRequest;
use Src\Item\Infrastructure\Http\Response\UpdateItemResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Src\Shared\Application\Bus\QueryBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final readonly class UpdateItemController
{
    public function __construct(
        private CommandBusInterface $commandBus,
        private QueryBusInterface $queryBus,
    ) {}

    #[OA\Patch(
        operationId: 'updateItem',
        description: 'Updates an existing item (optimistic concurrency via version)',
        summary: 'Update item',
        tags: ['Items'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Item updated',
                content: new OA\JsonContent(ref: new Model(type: UpdateItemResponse::class)),
            ),
            new OA\Response(ref: '#/components/responses/NotFound', response: 404),
            new OA\Response(ref: '#/components/responses/Conflict', response: 409),
            new OA\Response(ref: '#/components/responses/UnprocessableEntity', response: 422),
        ],
    )]
    #[Route('/api/v1/aci/items/{uuid}', methods: ['PATCH'])]
    public function __invoke(
        string $uuid,
        #[MapRequestPayload(acceptFormat: 'json')] UpdateItemRequest $request,
    ): JsonResponse {
        $this->commandBus->dispatch(UpdateItemCommand::createFromUuidAndRequest($uuid, $request));

        /** @var ItemResponse $item */
        $item = $this->queryBus->dispatch(new GetItemByUuidQuery($uuid));

        return UpdateItemResponse::fromQueryResult($item)->toJsonResponse();
    }
}
