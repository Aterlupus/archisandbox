<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Response;

use Src\Actor\Application\Response\ActorResponse;
use Symfony\Component\HttpFoundation\JsonResponse;

final readonly class AmendActorRolesResponse
{
    public function __construct(public ActorResponse $actor) {}

    public static function fromCommandResult(ActorResponse $actor): self
    {
        return new self($actor);
    }

    public function toJsonResponse(int $status = 200): JsonResponse
    {
        return new JsonResponse($this->actor, $status);
    }
}
