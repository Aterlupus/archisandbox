<?php

declare(strict_types=1);

namespace Src\Shared\Infrastructure\Http\Exception;

use RuntimeException;
use Src\Shared\Infrastructure\Http\HttpResult;

final class HttpClientException extends RuntimeException
{
    public function __construct(
        public readonly HttpResult $result,
    ) {
        parent::__construct(sprintf('HTTP client error: status %d', $result->statusCode), $result->statusCode);
    }
}
