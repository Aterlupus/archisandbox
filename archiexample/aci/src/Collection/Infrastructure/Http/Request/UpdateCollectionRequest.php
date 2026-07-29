<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Request;

use Src\Shared\Infrastructure\Http\JsonHttpBody;
use Symfony\Component\HttpFoundation\Request;

final readonly class UpdateCollectionRequest
{
    public function __construct(
        public string $uuid,
        public int $version,
        public string $name,
        public string $description,
    ) {}

    public static function fromHttp(Request $request, string $uuid): self
    {
        $body = JsonHttpBody::require($request, ['version', 'name', 'description']);

        return new self(
            $uuid,
            (int) $body['version'],
            (string) $body['name'],
            (string) $body['description'],
        );
    }
}
