<?php

declare(strict_types=1);

namespace Src\Shared\Infrastructure\Api\Httpbin\Request;

final readonly class HttpbinStatusRequest
{
    public function __construct(
        public int $statusCode,
    ) {}
}
