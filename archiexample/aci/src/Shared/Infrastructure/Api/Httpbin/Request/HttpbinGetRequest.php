<?php

declare(strict_types=1);

namespace Src\Shared\Infrastructure\Api\Httpbin\Request;

final readonly class HttpbinGetRequest
{
    /**
     * @param array<string, string> $query
     */
    public function __construct(
        public array $query = [],
    ) {}
}
