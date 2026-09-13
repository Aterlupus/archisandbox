<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Http\Controller;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Src\Item\Application\AmendItemStatus\AmendItemStatusCommand;
use Src\Item\Application\GetItemByUuid\GetItemByUuidQuery;
use Src\Item\Application\Response\ItemResponse;
use Src\Item\Infrastructure\Http\Request\AmendItemStatusRequest;
use Src\Item\Infrastructure\Http\Response\AmendItemStatusResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Src\Shared\Application\Bus\QueryBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final readonly class AmendItemStatusController
{
    public function __construct(
        private CommandBusInterface $commandBus,
        private QueryBusInterface $queryBus,
    ) {}

    #[OA\Patch(
        operationId: 'amendItemStatus',
        description: 'Amends only the status of an item',
        summary: 'Amend item status',
        tags: ['Items'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Item status amended',
                content: new OA\JsonContent(ref: new Model(type: AmendItemStatusResponse::class)),
            ),
            new OA\Response(ref: '#/components/responses/NotFound', response: 404),
            new OA\Response(ref: '#/components/responses/Conflict', response: 409),
            new OA\Response(ref: '#/components/responses/UnprocessableEntity', response: 422),
        ],
    )]
    #[Route('/api/v1/aci/items/{uuid}/status', methods: ['PATCH'])]
    public function __invoke(
        string $uuid,
        #[MapRequestPayload(acceptFormat: 'json')] AmendItemStatusRequest $request,
    ): JsonResponse {
        $this->commandBus->dispatch(AmendItemStatusCommand::createFromUuidAndRequest($uuid, $request));

        /** @var ItemResponse $item */
        $item = $this->queryBus->dispatch(new GetItemByUuidQuery($uuid));

        return AmendItemStatusResponse::fromQueryResult($item)->toJsonResponse();
    }
}
