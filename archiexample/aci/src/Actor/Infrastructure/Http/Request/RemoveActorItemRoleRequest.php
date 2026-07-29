<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Request;

use Src\Shared\Infrastructure\Http\JsonHttpBody;
use Symfony\Component\HttpFoundation\Request;

final readonly class RemoveActorItemRoleRequest
{
    public function __construct(
        public string $uuid,
        public int $version,
        public string $itemUuid,
    ) {}

    public static function fromHttp(Request $request, string $uuid, string $itemUuid): self
    {
        $body = JsonHttpBody::require($request, ['version']);

        return new self($uuid, (int) $body['version'], $itemUuid);
    }
}
