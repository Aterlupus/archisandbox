<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Http\Controller;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Src\Item\Application\DeleteItem\DeleteItemCommand;
use Src\Item\Infrastructure\Http\Request\DeleteItemRequest;
use Src\Item\Infrastructure\Http\Response\DeleteItemResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final readonly class DeleteItemController
{
    public function __construct(private CommandBusInterface $commandBus) {}

    #[OA\Delete(
        operationId: 'deleteItem',
        description: 'Deletes an item (optimistic concurrency via version)',
        summary: 'Delete item',
        tags: ['Items'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Item deleted',
                content: new OA\JsonContent(ref: new Model(type: DeleteItemResponse::class)),
            ),
            new OA\Response(ref: '#/components/responses/NotFound', response: 404),
            new OA\Response(ref: '#/components/responses/Conflict', response: 409),
            new OA\Response(ref: '#/components/responses/UnprocessableEntity', response: 422),
        ],
    )]
    #[Route('/api/v1/aci/items/{uuid}', methods: ['DELETE'])]
    public function __invoke(
        string $uuid,
        #[MapRequestPayload(acceptFormat: 'json')] DeleteItemRequest $request,
    ): JsonResponse {
        $this->commandBus->dispatch(DeleteItemCommand::createFromUuidAndRequest($uuid, $request));

        return new DeleteItemResponse($uuid)->toJsonResponse();
    }
}
