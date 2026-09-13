<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Controller;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Src\Collection\Application\GetCollectionByUuid\GetCollectionByUuidQuery;
use Src\Collection\Application\Response\CollectionResponse;
use Src\Collection\Application\UpdateCollection\UpdateCollectionCommand;
use Src\Collection\Infrastructure\Http\Request\UpdateCollectionRequest;
use Src\Collection\Infrastructure\Http\Response\UpdateCollectionResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Src\Shared\Application\Bus\QueryBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final readonly class UpdateCollectionController
{
    public function __construct(
        private CommandBusInterface $commandBus,
        private QueryBusInterface $queryBus,
    ) {}

    #[OA\Patch(
        operationId: 'updateCollection',
        description: 'Updates an existing collection (optimistic concurrency via version)',
        summary: 'Update collection',
        tags: ['Collections'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Collection updated',
                content: new OA\JsonContent(ref: new Model(type: UpdateCollectionResponse::class)),
            ),
            new OA\Response(ref: '#/components/responses/NotFound', response: 404),
            new OA\Response(ref: '#/components/responses/Conflict', response: 409),
            new OA\Response(ref: '#/components/responses/UnprocessableEntity', response: 422),
        ],
    )]
    #[Route('/api/v1/aci/collections/{uuid}', methods: ['PATCH'])]
    public function __invoke(
        string $uuid,
        #[MapRequestPayload(acceptFormat: 'json')] UpdateCollectionRequest $request,
    ): JsonResponse {
        $this->commandBus->dispatch(UpdateCollectionCommand::createFromUuidAndRequest($uuid, $request));

        /** @var CollectionResponse $collection */
        $collection = $this->queryBus->dispatch(new GetCollectionByUuidQuery($uuid));

        return UpdateCollectionResponse::fromQueryResult($collection)->toJsonResponse();
    }
}
