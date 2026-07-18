<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Act;

use Illuminate\Testing\TestResponse;
use JsonException;
use Symfony\Component\HttpFoundation\StreamedResponse;

final readonly class ApiResult
{
    public function __construct(private TestResponse $response)
    {
    }

    public function getStatusCode(): int
    {
        return $this->response->baseResponse->getStatusCode();
    }

    public function getRawBody(): string
    {
        if ($this->response->baseResponse instanceof StreamedResponse) {
            return $this->response->streamedContent();
        }

        return $this->response->getContent() ?: '';
    }

    public function getJsonBody(): array|string
    {
        try {
            return json_decode($this->getRawBody(), true, flags: JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return $this->getRawBody();
        }
    }

    public function getHeader(string $name): ?string
    {
        return $this->response->headers->get($name);
    }

    public function getTestResponse(): TestResponse
    {
        return $this->response;
    }
}
