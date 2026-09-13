<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Controller;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Src\Actor\Application\DeleteActor\DeleteActorCommand;
use Src\Actor\Infrastructure\Http\Request\DeleteActorRequest;
use Src\Actor\Infrastructure\Http\Response\DeleteActorResponse;
use Src\Shared\Application\Bus\CommandBusInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final readonly class DeleteActorController
{
    public function __construct(private CommandBusInterface $commandBus) {}

    #[OA\Delete(
        operationId: 'deleteActor',
        description: 'Deletes an actor (optimistic concurrency via version)',
        summary: 'Delete actor',
        tags: ['Actors'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Actor deleted',
                content: new OA\JsonContent(ref: new Model(type: DeleteActorResponse::class)),
            ),
            new OA\Response(ref: '#/components/responses/NotFound', response: 404),
            new OA\Response(ref: '#/components/responses/Conflict', response: 409),
            new OA\Response(ref: '#/components/responses/UnprocessableEntity', response: 422),
        ],
    )]
    #[Route('/api/v1/aci/actors/{uuid}', methods: ['DELETE'])]
    public function __invoke(
        string $uuid,
        #[MapRequestPayload(acceptFormat: 'json')] DeleteActorRequest $request,
    ): JsonResponse {
        $this->commandBus->dispatch(DeleteActorCommand::createFromUuidAndRequest($uuid, $request));

        return new DeleteActorResponse($uuid)->toJsonResponse();
    }
}
