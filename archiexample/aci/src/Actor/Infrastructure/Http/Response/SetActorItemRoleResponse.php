<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Response;

use Src\Actor\Application\Response\ActorItemRoleResponse;
use Symfony\Component\HttpFoundation\JsonResponse;

final readonly class SetActorItemRoleResponse
{
    public function __construct(public ActorItemRoleResponse $actorItemRole) {}

    public static function fromCommandResult(ActorItemRoleResponse $actorItemRole): self
    {
        return new self($actorItemRole);
    }

    public function toJsonResponse(int $status = 200): JsonResponse
    {
        return new JsonResponse($this->actorItemRole, $status);
    }
}
