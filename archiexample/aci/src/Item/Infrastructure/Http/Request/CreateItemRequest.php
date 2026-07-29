<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Http\Request;

use Src\Shared\Infrastructure\Http\JsonHttpBody;
use Symfony\Component\HttpFoundation\Request;

final readonly class CreateItemRequest
{
    public function __construct(
        public string $name,
        public string $description,
        public string $status,
        public string $type,
    ) {}

    public static function fromHttp(Request $request): self
    {
        $body = JsonHttpBody::require($request, ['name', 'description', 'status', 'type']);

        return new self(
            (string) $body['name'],
            (string) $body['description'],
            (string) $body['status'],
            (string) $body['type'],
        );
    }
}
