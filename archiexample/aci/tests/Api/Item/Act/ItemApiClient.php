<?php

declare(strict_types=1);

namespace App\Tests\Api\Item\Act;

use App\Tests\Api\Framework\Act\ApiResult;
use App\Tests\Api\Framework\Act\HttpApiClient;
use App\Tests\Api\Item\ItemRoutes;

final readonly class ItemApiClient extends HttpApiClient
{
    /**
     * @param array<string, mixed> $payload
     */
    public function createItem(array $payload): ApiResult
    {
        return $this->post(ItemRoutes::ITEMS, $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function updateItem(string $uuid, array $payload): ApiResult
    {
        return $this->patch(ItemRoutes::item($uuid), $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function amendItemStatus(string $uuid, array $payload): ApiResult
    {
        return $this->patch(ItemRoutes::itemStatus($uuid), $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function deleteItem(string $uuid, array $payload): ApiResult
    {
        return $this->delete(ItemRoutes::item($uuid), $payload);
    }
}
