<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Request;

use Src\Shared\Infrastructure\Http\JsonHttpBody;
use Symfony\Component\HttpFoundation\Request;

final readonly class UpdateActorRequest
{
    /**
     * @param string[] $roles
     */
    public function __construct(
        public string $uuid,
        public int $version,
        public string $name,
        public string $description,
        public string $type,
        public array $roles,
    ) {}

    public static function fromHttp(Request $request, string $uuid): self
    {
        $body = JsonHttpBody::require($request, ['version', 'name', 'description', 'type', 'roles']);

        return new self(
            $uuid,
            (int) $body['version'],
            (string) $body['name'],
            (string) $body['description'],
            (string) $body['type'],
            JsonHttpBody::requireArrayField($body, 'roles'),
        );
    }
}
