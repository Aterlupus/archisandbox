<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Http\Request;

use Src\Shared\Infrastructure\Http\JsonHttpBody;
use Symfony\Component\HttpFoundation\Request;

final readonly class AmendItemStatusRequest
{
    public function __construct(
        public string $uuid,
        public int $version,
        public string $status,
    ) {}

    public static function fromHttp(Request $request, string $uuid): self
    {
        $body = JsonHttpBody::require($request, ['version', 'status']);

        return new self(
            $uuid,
            (int) $body['version'],
            (string) $body['status'],
        );
    }
}
