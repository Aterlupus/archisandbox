<?php

declare(strict_types=1);

namespace Src\Shared\Infrastructure\Api\Httpbin\Request;

final readonly class HttpbinPostRequest
{
    /**
     * @param array<string, mixed> $payload
     */
    public function __construct(
        public array $payload = [],
    ) {}

    public function toHttpBody(): string
    {
        return json_encode($this->payload, JSON_THROW_ON_ERROR);
    }
}
