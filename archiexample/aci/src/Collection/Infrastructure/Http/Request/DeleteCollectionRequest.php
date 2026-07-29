<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Request;

use Src\Shared\Infrastructure\Http\JsonHttpBody;
use Symfony\Component\HttpFoundation\Request;

final readonly class DeleteCollectionRequest
{
    public function __construct(
        public string $uuid,
        public int $version,
    ) {}

    public static function fromHttp(Request $request, string $uuid): self
    {
        $body = JsonHttpBody::require($request, ['version']);

        return new self($uuid, (int) $body['version']);
    }
}
