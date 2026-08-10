<?php

declare(strict_types=1);

namespace Src\Shared\Infrastructure\Http;

final readonly class HttpResult
{
    /**
     * @param array<string, list<string>> $headers
     */
    public function __construct(
        public int $statusCode,
        public array $headers,
        public string $body,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function json(): array
    {
        if ('' === $this->body) {
            return [];
        }

        $decoded = json_decode($this->body, true);
        if (!is_array($decoded)) {
            throw new \JsonException('HttpResult body is not a JSON object/array');
        }

        return $decoded;
    }
}
