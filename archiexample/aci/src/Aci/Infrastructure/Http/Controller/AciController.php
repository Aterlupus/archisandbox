<?php
declare(strict_types=1);

namespace Src\Aci\Infrastructure\Http\Controller;

use InvalidArgumentException;
use Src\Aci\Application\Actor\AmendActorRoles\AmendActorRolesCommand;
use Src\Aci\Application\Actor\AmendActorRoles\AmendActorRolesCommandHandler;
use Src\Aci\Application\Actor\CreateActor\CreateActorCommand;
use Src\Aci\Application\Actor\CreateActor\CreateActorCommandHandler;
use Src\Aci\Application\Actor\DeleteActor\DeleteActorCommand;
use Src\Aci\Application\Actor\DeleteActor\DeleteActorCommandHandler;
use Src\Aci\Application\Actor\RemoveActorItemRole\RemoveActorItemRoleCommand;
use Src\Aci\Application\Actor\RemoveActorItemRole\RemoveActorItemRoleCommandHandler;
use Src\Aci\Application\Actor\SetActorItemRole\SetActorItemRoleCommand;
use Src\Aci\Application\Actor\SetActorItemRole\SetActorItemRoleCommandHandler;
use Src\Aci\Application\Actor\UpdateActor\UpdateActorCommand;
use Src\Aci\Application\Actor\UpdateActor\UpdateActorCommandHandler;
use Src\Aci\Application\Collection\AddItemToCollection\AddItemToCollectionCommand;
use Src\Aci\Application\Collection\AddItemToCollection\AddItemToCollectionCommandHandler;
use Src\Aci\Application\Collection\CreateCollection\CreateCollectionCommand;
use Src\Aci\Application\Collection\CreateCollection\CreateCollectionCommandHandler;
use Src\Aci\Application\Collection\DeleteCollection\DeleteCollectionCommand;
use Src\Aci\Application\Collection\DeleteCollection\DeleteCollectionCommandHandler;
use Src\Aci\Application\Collection\RemoveItemFromCollection\RemoveItemFromCollectionCommand;
use Src\Aci\Application\Collection\RemoveItemFromCollection\RemoveItemFromCollectionCommandHandler;
use Src\Aci\Application\Collection\UpdateCollection\UpdateCollectionCommand;
use Src\Aci\Application\Collection\UpdateCollection\UpdateCollectionCommandHandler;
use Src\Aci\Application\Item\AmendItemStatus\AmendItemStatusCommand;
use Src\Aci\Application\Item\AmendItemStatus\AmendItemStatusCommandHandler;
use Src\Aci\Application\Item\CreateItem\CreateItemCommand;
use Src\Aci\Application\Item\CreateItem\CreateItemCommandHandler;
use Src\Aci\Application\Item\DeleteItem\DeleteItemCommand;
use Src\Aci\Application\Item\DeleteItem\DeleteItemCommandHandler;
use Src\Aci\Application\Item\UpdateItem\UpdateItemCommand;
use Src\Aci\Application\Item\UpdateItem\UpdateItemCommandHandler;
use Src\Aci\Domain\Exception\DomainValidationException;
use Src\Aci\Domain\Exception\ReferentialIntegrityException;
use Src\Aci\Domain\Exception\VersionMismatchException;
use Src\Shared\Domain\UseCase\Exception\EntityNotFoundByUuidException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1/aci')]
final class AciController
{
    #[Route('/items', methods: ['POST'])]
    public function createItem(Request $request, CreateItemCommandHandler $handler): JsonResponse
    {
        return $this->handle(fn(): JsonResponse => new JsonResponse(
            $handler(new CreateItemCommand(...$this->values($request, ['name', 'description', 'status', 'type']))),
            201,
        ));
    }

    #[Route('/items/{uuid}', methods: ['PATCH'])]
    public function updateItem(string $uuid, Request $request, UpdateItemCommandHandler $handler): JsonResponse
    {
        return $this->handle(function () use ($handler, $request, $uuid): JsonResponse {
            $body = $this->body($request, ['version', 'name', 'description', 'status', 'type']);

            return new JsonResponse($handler(new UpdateItemCommand(
                $uuid,
                (int) $body['version'],
                (string) $body['name'],
                (string) $body['description'],
                (string) $body['status'],
                (string) $body['type'],
            )));
        });
    }

    #[Route('/items/{uuid}/status', methods: ['PATCH'])]
    public function amendItemStatus(string $uuid, Request $request, AmendItemStatusCommandHandler $handler): JsonResponse
    {
        return $this->handle(function () use ($handler, $request, $uuid): JsonResponse {
            $body = $this->body($request, ['version', 'status']);

            return new JsonResponse($handler(new AmendItemStatusCommand(
                $uuid,
                (int) $body['version'],
                (string) $body['status'],
            )));
        });
    }

    #[Route('/items/{uuid}', methods: ['DELETE'])]
    public function deleteItem(string $uuid, Request $request, DeleteItemCommandHandler $handler): JsonResponse
    {
        return $this->handle(function () use ($handler, $request, $uuid): JsonResponse {
            $body = $this->body($request, ['version']);
            $handler(new DeleteItemCommand($uuid, (int) $body['version']));

            return new JsonResponse(['uuid' => $uuid]);
        });
    }

    #[Route('/collections', methods: ['POST'])]
    public function createCollection(Request $request, CreateCollectionCommandHandler $handler): JsonResponse
    {
        return $this->handle(fn(): JsonResponse => new JsonResponse(
            $handler(new CreateCollectionCommand(...$this->values($request, ['name', 'description']))),
            201,
        ));
    }

    #[Route('/collections/{uuid}', methods: ['PATCH'])]
    public function updateCollection(string $uuid, Request $request, UpdateCollectionCommandHandler $handler): JsonResponse
    {
        return $this->handle(function () use ($handler, $request, $uuid): JsonResponse {
            $body = $this->body($request, ['version', 'name', 'description']);

            return new JsonResponse($handler(new UpdateCollectionCommand(
                $uuid,
                (int) $body['version'],
                (string) $body['name'],
                (string) $body['description'],
            )));
        });
    }

    #[Route('/collections/{uuid}/items', methods: ['POST'])]
    public function addItemToCollection(string $uuid, Request $request, AddItemToCollectionCommandHandler $handler): JsonResponse
    {
        return $this->handle(function () use ($handler, $request, $uuid): JsonResponse {
            $body = $this->body($request, ['version', 'itemUuid']);

            return new JsonResponse($handler(new AddItemToCollectionCommand(
                $uuid,
                (int) $body['version'],
                (string) $body['itemUuid'],
            )));
        });
    }

    #[Route('/collections/{uuid}/items/{itemUuid}', methods: ['DELETE'])]
    public function removeItemFromCollection(
        string $uuid,
        string $itemUuid,
        Request $request,
        RemoveItemFromCollectionCommandHandler $handler,
    ): JsonResponse {
        return $this->handle(function () use ($handler, $itemUuid, $request, $uuid): JsonResponse {
            $body = $this->body($request, ['version']);

            return new JsonResponse($handler(new RemoveItemFromCollectionCommand(
                $uuid,
                (int) $body['version'],
                $itemUuid,
            )));
        });
    }

    #[Route('/collections/{uuid}', methods: ['DELETE'])]
    public function deleteCollection(string $uuid, Request $request, DeleteCollectionCommandHandler $handler): JsonResponse
    {
        return $this->handle(function () use ($handler, $request, $uuid): JsonResponse {
            $body = $this->body($request, ['version']);
            $handler(new DeleteCollectionCommand($uuid, (int) $body['version']));

            return new JsonResponse(['uuid' => $uuid]);
        });
    }

    #[Route('/actors', methods: ['POST'])]
    public function createActor(Request $request, CreateActorCommandHandler $handler): JsonResponse
    {
        return $this->handle(function () use ($handler, $request): JsonResponse {
            $body = $this->body($request, ['name', 'description', 'type', 'roles']);

            return new JsonResponse($handler(new CreateActorCommand(
                (string) $body['name'],
                (string) $body['description'],
                (string) $body['type'],
                $this->arrayValue($body, 'roles'),
            )), 201);
        });
    }

    #[Route('/actors/{uuid}', methods: ['PATCH'])]
    public function updateActor(string $uuid, Request $request, UpdateActorCommandHandler $handler): JsonResponse
    {
        return $this->handle(function () use ($handler, $request, $uuid): JsonResponse {
            $body = $this->body($request, ['version', 'name', 'description', 'type', 'roles']);

            return new JsonResponse($handler(new UpdateActorCommand(
                $uuid,
                (int) $body['version'],
                (string) $body['name'],
                (string) $body['description'],
                (string) $body['type'],
                $this->arrayValue($body, 'roles'),
            )));
        });
    }

    #[Route('/actors/{uuid}/roles', methods: ['PATCH'])]
    public function amendActorRoles(string $uuid, Request $request, AmendActorRolesCommandHandler $handler): JsonResponse
    {
        return $this->handle(function () use ($handler, $request, $uuid): JsonResponse {
            $body = $this->body($request, ['version', 'roles']);

            return new JsonResponse($handler(new AmendActorRolesCommand(
                $uuid,
                (int) $body['version'],
                $this->arrayValue($body, 'roles'),
            )));
        });
    }

    #[Route('/actors/{uuid}/items/{itemUuid}/role', methods: ['PUT'])]
    public function setActorItemRole(
        string $uuid,
        string $itemUuid,
        Request $request,
        SetActorItemRoleCommandHandler $handler,
    ): JsonResponse {
        return $this->handle(function () use ($handler, $itemUuid, $request, $uuid): JsonResponse {
            $body = $this->body($request, ['version', 'role']);

            return new JsonResponse($handler(new SetActorItemRoleCommand(
                $uuid,
                (int) $body['version'],
                $itemUuid,
                (string) $body['role'],
            )));
        });
    }

    #[Route('/actors/{uuid}/items/{itemUuid}/role', methods: ['DELETE'])]
    public function removeActorItemRole(
        string $uuid,
        string $itemUuid,
        Request $request,
        RemoveActorItemRoleCommandHandler $handler,
    ): JsonResponse {
        return $this->handle(function () use ($handler, $itemUuid, $request, $uuid): JsonResponse {
            $body = $this->body($request, ['version']);
            $handler(new RemoveActorItemRoleCommand($uuid, (int) $body['version'], $itemUuid));

            return new JsonResponse(['actorUuid' => $uuid, 'itemUuid' => $itemUuid]);
        });
    }

    #[Route('/actors/{uuid}', methods: ['DELETE'])]
    public function deleteActor(string $uuid, Request $request, DeleteActorCommandHandler $handler): JsonResponse
    {
        return $this->handle(function () use ($handler, $request, $uuid): JsonResponse {
            $body = $this->body($request, ['version']);
            $handler(new DeleteActorCommand($uuid, (int) $body['version']));

            return new JsonResponse(['uuid' => $uuid]);
        });
    }

    private function handle(callable $operation): JsonResponse
    {
        try {
            return $operation();
        } catch (EntityNotFoundByUuidException) {
            return new JsonResponse(['error' => 'Entity not found.'], 404);
        } catch (VersionMismatchException $exception) {
            return new JsonResponse(['error' => $exception->getMessage()], 409);
        } catch (ReferentialIntegrityException $exception) {
            return new JsonResponse(['error' => $exception->getMessage()], 409);
        } catch (DomainValidationException|InvalidArgumentException $exception) {
            return new JsonResponse(['error' => $exception->getMessage()], 422);
        }
    }

    /**
     * @param string[] $requiredFields
     */
    private function body(Request $request, array $requiredFields): array
    {
        $body = json_decode($request->getContent() ?: '{}', true);
        if (!is_array($body)) {
            throw new DomainValidationException('Request body must be a JSON object.');
        }

        foreach ($requiredFields as $field) {
            if (!array_key_exists($field, $body)) {
                throw new DomainValidationException(sprintf('Missing required field "%s".', $field));
            }
        }

        return $body;
    }

    /**
     * @param string[] $fields
     *
     * @return string[]
     */
    private function values(Request $request, array $fields): array
    {
        $body = $this->body($request, $fields);

        return array_map(static fn(string $field): string => (string) $body[$field], $fields);
    }

    /**
     * @return string[]
     */
    private function arrayValue(array $body, string $field): array
    {
        if (!is_array($body[$field])) {
            throw new DomainValidationException(sprintf('Field "%s" must be an array.', $field));
        }

        return $body[$field];
    }
}
