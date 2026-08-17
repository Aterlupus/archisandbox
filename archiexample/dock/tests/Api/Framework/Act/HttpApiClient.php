<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Act;

use App\Tests\Api\Framework\ApiTestCase;

abstract readonly class HttpApiClient
{
    public function __construct(private ApiTestCase $testCase)
    {
    }

    /**
     * @param array<string, string> $headers
     */
    protected function get(string $uri, array $headers = []): ApiResult
    {
        return $this->request('GET', $uri, null, $headers);
    }

    /**
     * @param array<string, string> $headers
     */
    protected function delete(string $uri, ?array $payload = null, array $headers = []): ApiResult
    {
        return $this->request('DELETE', $uri, $payload, $headers);
    }

    /**
     * @param array<string, mixed> $payload
     * @param array<string, string> $headers
     */
    protected function post(string $uri, array $payload, array $headers = []): ApiResult
    {
        return $this->request('POST', $uri, $payload, $headers);
    }

    /**
     * @param array<string, mixed> $payload
     * @param array<string, string> $headers
     */
    protected function patch(string $uri, array $payload, array $headers = []): ApiResult
    {
        return $this->request('PATCH', $uri, $payload, $headers);
    }

    /**
     * @param array<string, mixed> $payload
     * @param array<string, string> $headers
     */
    protected function put(string $uri, array $payload, array $headers = []): ApiResult
    {
        return $this->request('PUT', $uri, $payload, $headers);
    }

    /**
     * @param array<string, mixed>|null $payload
     * @param array<string, string> $headers
     */
    protected function request(string $method, string $uri, ?array $payload = null, array $headers = []): ApiResult
    {
        return $this->testCase->callApi($method, $uri, $payload ?? [], $headers);
    }
}
