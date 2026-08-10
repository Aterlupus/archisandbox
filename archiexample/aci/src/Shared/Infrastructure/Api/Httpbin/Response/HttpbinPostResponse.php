<?php

declare(strict_types=1);

namespace Src\Shared\Infrastructure\Api\Httpbin\Response;

use Src\Shared\Infrastructure\Http\HttpResult;

final readonly class HttpbinPostResponse
{
    /**
     * @param array<string, mixed> $json
     */
    public function __construct(
        public int $statusCode,
        public array $json,
    ) {}

    public static function fromHttp(HttpResult $result): self
    {
        return new self($result->statusCode, $result->json());
    }
}
