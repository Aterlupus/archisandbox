<?php

declare(strict_types=1);

namespace App\Tests\Api\Actor\Act;

use App\Tests\Api\Actor\ActorRoutes;
use App\Tests\Api\Framework\Act\ApiResult;
use App\Tests\Api\Framework\Act\HttpApiClient;

final readonly class ActorApiClient extends HttpApiClient
{
    /**
     * @param array<string, mixed> $payload
     */
    public function createActor(array $payload): ApiResult
    {
        return $this->post(ActorRoutes::ACTORS, $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function updateActor(string $uuid, array $payload): ApiResult
    {
        return $this->patch(ActorRoutes::actor($uuid), $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function amendActorRoles(string $uuid, array $payload): ApiResult
    {
        return $this->patch(ActorRoutes::actorRoles($uuid), $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function setActorItemRole(string $actorUuid, string $itemUuid, array $payload): ApiResult
    {
        return $this->put(ActorRoutes::actorItemRole($actorUuid, $itemUuid), $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function removeActorItemRole(string $actorUuid, string $itemUuid, array $payload): ApiResult
    {
        return $this->delete(ActorRoutes::actorItemRole($actorUuid, $itemUuid), $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function deleteActor(string $uuid, array $payload): ApiResult
    {
        return $this->delete(ActorRoutes::actor($uuid), $payload);
    }
}
