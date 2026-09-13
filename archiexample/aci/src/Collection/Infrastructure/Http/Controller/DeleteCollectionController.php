<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Controller;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Src\Collection\Application\DeleteCollection\DeleteCollectionCommand;
use Src\Collection\Infrastructure\Http\Request\DeleteCollectionRequest;
use Src\Collection\Infrastructure\Http\Response\DeleteCollectionResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final readonly class DeleteCollectionController
{
    public function __construct(private CommandBusInterface $commandBus) {}

    #[OA\Delete(
        operationId: 'deleteCollection',
        description: 'Deletes a collection (optimistic concurrency via version)',
        summary: 'Delete collection',
        tags: ['Collections'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Collection deleted',
                content: new OA\JsonContent(ref: new Model(type: DeleteCollectionResponse::class)),
            ),
            new OA\Response(ref: '#/components/responses/NotFound', response: 404),
            new OA\Response(ref: '#/components/responses/Conflict', response: 409),
            new OA\Response(ref: '#/components/responses/UnprocessableEntity', response: 422),
        ],
    )]
    #[Route('/api/v1/aci/collections/{uuid}', methods: ['DELETE'])]
    public function __invoke(
        string $uuid,
        #[MapRequestPayload(acceptFormat: 'json')] DeleteCollectionRequest $request,
    ): JsonResponse {
        $this->commandBus->dispatch(DeleteCollectionCommand::createFromUuidAndRequest($uuid, $request));

        return new DeleteCollectionResponse($uuid)->toJsonResponse();
    }
}
