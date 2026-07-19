<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Act;

use JsonException;
use Symfony\Component\HttpFoundation\Response;

final readonly class ApiResult
{
    public function __construct(private Response $response)
    {
    }

    public function getStatusCode(): int
    {
        return $this->response->getStatusCode();
    }

    public function getRawBody(): string
    {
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

    public function getResponse(): Response
    {
        return $this->response;
    }
}
