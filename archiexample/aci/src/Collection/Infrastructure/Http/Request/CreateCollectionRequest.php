<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Request;

use Src\Shared\Infrastructure\Http\JsonHttpBody;
use Symfony\Component\HttpFoundation\Request;

final readonly class CreateCollectionRequest
{
    public function __construct(
        public string $name,
        public string $description,
    ) {}

    public static function fromHttp(Request $request): self
    {
        $body = JsonHttpBody::require($request, ['name', 'description']);

        return new self(
            (string) $body['name'],
            (string) $body['description'],
        );
    }
}
