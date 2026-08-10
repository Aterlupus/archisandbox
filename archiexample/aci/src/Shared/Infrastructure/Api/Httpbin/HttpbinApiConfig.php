<?php

declare(strict_types=1);

namespace Src\Shared\Infrastructure\Api\Httpbin;

final readonly class HttpbinApiConfig
{
    public function __construct(
        public string $baseUrl = 'https://httpbin.org',
    ) {}
}
