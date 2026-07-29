<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Request;

use Src\Shared\Infrastructure\Http\JsonHttpBody;
use Symfony\Component\HttpFoundation\Request;

final readonly class AmendActorRolesRequest
{
    /**
     * @param string[] $roles
     */
    public function __construct(
        public string $uuid,
        public int $version,
        public array $roles,
    ) {}

    public static function fromHttp(Request $request, string $uuid): self
    {
        $body = JsonHttpBody::require($request, ['version', 'roles']);

        return new self(
            $uuid,
            (int) $body['version'],
            JsonHttpBody::requireArrayField($body, 'roles'),
        );
    }
}
