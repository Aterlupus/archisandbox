<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Act;

/**
 * Immutable snapshot of one API test HTTP round-trip.
 */
final readonly class HttpApiExchange
{
    /**
     * @param array<string, mixed>  $requestBody
     * @param array<string, string> $requestHeaders
     */
    public function __construct(
        public string $method,
        public string $uri,
        public array $requestBody,
        public array $requestHeaders,
        public ApiResult $result,
    ) {
    }
}
