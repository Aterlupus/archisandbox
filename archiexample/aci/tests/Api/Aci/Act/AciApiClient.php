<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci\Act;

use App\Tests\Api\Aci\AciRoutes;
use App\Tests\Api\Framework\Act\ApiResult;
use App\Tests\Api\Framework\Act\HttpApiClient;

final readonly class AciApiClient extends HttpApiClient
{
    /**
     * @param array<string, mixed> $payload
     */
    public function createItem(array $payload): ApiResult
    {
        return $this->post(AciRoutes::ITEMS, $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function updateItem(string $uuid, array $payload): ApiResult
    {
        return $this->patch(AciRoutes::item($uuid), $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function amendItemStatus(string $uuid, array $payload): ApiResult
    {
        return $this->patch(AciRoutes::itemStatus($uuid), $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function deleteItem(string $uuid, array $payload): ApiResult
    {
        return $this->delete(AciRoutes::item($uuid), $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function createCollection(array $payload): ApiResult
    {
        return $this->post(AciRoutes::COLLECTIONS, $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function updateCollection(string $uuid, array $payload): ApiResult
    {
        return $this->patch(AciRoutes::collection($uuid), $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function addItemToCollection(string $uuid, array $payload): ApiResult
    {
        return $this->post(AciRoutes::collectionItems($uuid), $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function removeItemFromCollection(string $collectionUuid, string $itemUuid, array $payload): ApiResult
    {
        return $this->delete(AciRoutes::collectionItem($collectionUuid, $itemUuid), $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function deleteCollection(string $uuid, array $payload): ApiResult
    {
        return $this->delete(AciRoutes::collection($uuid), $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function createActor(array $payload): ApiResult
    {
        return $this->post(AciRoutes::ACTORS, $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function updateActor(string $uuid, array $payload): ApiResult
    {
        return $this->patch(AciRoutes::actor($uuid), $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function amendActorRoles(string $uuid, array $payload): ApiResult
    {
        return $this->patch(AciRoutes::actorRoles($uuid), $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function setActorItemRole(string $actorUuid, string $itemUuid, array $payload): ApiResult
    {
        return $this->put(AciRoutes::actorItemRole($actorUuid, $itemUuid), $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function removeActorItemRole(string $actorUuid, string $itemUuid, array $payload): ApiResult
    {
        return $this->delete(AciRoutes::actorItemRole($actorUuid, $itemUuid), $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function deleteActor(string $uuid, array $payload): ApiResult
    {
        return $this->delete(AciRoutes::actor($uuid), $payload);
    }
}
