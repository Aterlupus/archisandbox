<?php

declare(strict_types=1);

namespace App\Tests\Api\Collection\Act;

use App\Tests\Api\Collection\CollectionRoutes;
use App\Tests\Api\Framework\Act\ApiResult;
use App\Tests\Api\Framework\Act\HttpApiClient;

final readonly class CollectionApiClient extends HttpApiClient
{
    /**
     * @param array<string, mixed> $payload
     */
    public function createCollection(array $payload): ApiResult
    {
        return $this->post(CollectionRoutes::COLLECTIONS, $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function updateCollection(string $uuid, array $payload): ApiResult
    {
        return $this->patch(CollectionRoutes::collection($uuid), $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function addItemToCollection(string $uuid, array $payload): ApiResult
    {
        return $this->post(CollectionRoutes::collectionItems($uuid), $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function removeItemFromCollection(string $collectionUuid, string $itemUuid, array $payload): ApiResult
    {
        return $this->delete(CollectionRoutes::collectionItem($collectionUuid, $itemUuid), $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function deleteCollection(string $uuid, array $payload): ApiResult
    {
        return $this->delete(CollectionRoutes::collection($uuid), $payload);
    }
}
