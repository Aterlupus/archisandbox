<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Http\Controller;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Src\Item\Application\CreateItem\CreateItemCommand;
use Src\Item\Application\GetItemByUuid\GetItemByUuidQuery;
use Src\Item\Application\Response\ItemResponse;
use Src\Item\Infrastructure\Http\Request\CreateItemRequest;
use Src\Item\Infrastructure\Http\Response\CreateItemResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Src\Shared\Application\Bus\QueryBusInterface;
use Src\Shared\Domain\UuidGenerator;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final readonly class CreateItemController
{
    public function __construct(
        private CommandBusInterface $commandBus,
        private QueryBusInterface $queryBus,
    ) {}

    #[OA\Post(
        operationId: 'createItem',
        description: 'Creates a new item',
        summary: 'Create item',
        tags: ['Items'],
        responses: [
            new OA\Response(
                response: 201,
                description: 'Item created',
                content: new OA\JsonContent(ref: new Model(type: CreateItemResponse::class)),
            ),
            new OA\Response(ref: '#/components/responses/UnprocessableEntity', response: 422),
        ],
    )]
    #[Route('/api/v1/aci/items', methods: ['POST'])]
    public function __invoke(#[MapRequestPayload(acceptFormat: 'json')] CreateItemRequest $request): JsonResponse
    {
        $uuid = UuidGenerator::generate();

        $this->commandBus->dispatch(CreateItemCommand::createFromUuidAndRequest($uuid, $request));

        /** @var ItemResponse $item */
        $item = $this->queryBus->dispatch(new GetItemByUuidQuery($uuid));

        return CreateItemResponse::fromQueryResult($item)->toJsonResponse();
    }
}
