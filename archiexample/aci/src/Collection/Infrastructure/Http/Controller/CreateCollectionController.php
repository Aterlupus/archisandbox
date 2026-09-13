<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Controller;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Src\Collection\Application\CreateCollection\CreateCollectionCommand;
use Src\Collection\Application\GetCollectionByUuid\GetCollectionByUuidQuery;
use Src\Collection\Application\Response\CollectionResponse;
use Src\Collection\Infrastructure\Http\Request\CreateCollectionRequest;
use Src\Collection\Infrastructure\Http\Response\CreateCollectionResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Src\Shared\Application\Bus\QueryBusInterface;
use Src\Shared\Domain\UuidGenerator;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final readonly class CreateCollectionController
{
    public function __construct(
        private CommandBusInterface $commandBus,
        private QueryBusInterface $queryBus,
    ) {}

    #[OA\Post(
        operationId: 'createCollection',
        description: 'Creates a new collection',
        summary: 'Create collection',
        tags: ['Collections'],
        responses: [
            new OA\Response(
                response: 201,
                description: 'Collection created',
                content: new OA\JsonContent(ref: new Model(type: CreateCollectionResponse::class)),
            ),
            new OA\Response(ref: '#/components/responses/UnprocessableEntity', response: 422),
        ],
    )]
    #[Route('/api/v1/aci/collections', methods: ['POST'])]
    public function __invoke(#[MapRequestPayload(acceptFormat: 'json')] CreateCollectionRequest $request): JsonResponse
    {
        $uuid = UuidGenerator::generate();

        $this->commandBus->dispatch(CreateCollectionCommand::createFromUuidAndRequest($uuid, $request));

        /** @var CollectionResponse $collection */
        $collection = $this->queryBus->dispatch(new GetCollectionByUuidQuery($uuid));

        return CreateCollectionResponse::fromQueryResult($collection)->toJsonResponse();
    }
}
