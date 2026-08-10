<?php

declare(strict_types=1);

namespace Src\Shared\Infrastructure\Http;

use Psr\Log\LoggerInterface;
use Src\Shared\Infrastructure\Http\Exception\HttpClientException;
use Src\Shared\Infrastructure\Http\Exception\HttpTransportException;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface as SymfonyHttpClientInterface;

final readonly class HttpClient
{
    private const array REDACT_HEADERS = [
        'authorization',
        'cookie',
        'set-cookie',
        'x-api-key',
        'proxy-authorization',
    ];

    private const int BODY_LOG_LIMIT = 2048;

    public function __construct(
        private SymfonyHttpClientInterface $httpClient,
        private LoggerInterface $logger,
    ) {}

    /**
     * @param array<string, string> $headers
     */
    public function request(
        string $method,
        string $url,
        HttpErrorMode $errorMode,
        ?string $body = null,
        array $headers = [],
    ): HttpResult {
        $this->logger->info('Outbound HTTP request', [
            'method' => $method,
            'url' => $url,
            'headers' => $this->redactHeaders($headers),
            'body' => $this->truncateBody($body),
        ]);

        try {
            $response = $this->httpClient->request($method, $url, [
                'headers' => $headers,
                'body' => $body,
            ]);
            $statusCode = $response->getStatusCode();
            $responseHeaders = $response->getHeaders(false);
            $responseBody = $response->getContent(false);
        } catch (TransportExceptionInterface $exception) {
            $this->logger->error('Outbound HTTP transport failure', [
                'method' => $method,
                'url' => $url,
                'error' => $exception->getMessage(),
            ]);

            throw new HttpTransportException(
                sprintf('Outbound HTTP transport failed for %s %s', $method, $url),
                $exception,
            );
        }

        $result = new HttpResult($statusCode, $responseHeaders, $responseBody);

        $this->logger->info('Outbound HTTP response', [
            'method' => $method,
            'url' => $url,
            'status' => $result->statusCode,
            'headers' => $this->redactHeaders($this->flattenHeaders($result->headers)),
            'body' => $this->truncateBody($result->body),
        ]);

        if ($result->statusCode >= 400 && HttpErrorMode::ThrowOnHttpError === $errorMode) {
            throw new HttpClientException($result);
        }

        return $result;
    }

    /**
     * @param array<string, string> $headers
     *
     * @return array<string, string>
     */
    private function redactHeaders(array $headers): array
    {
        $redacted = [];
        foreach ($headers as $name => $value) {
            $redacted[$name] = in_array(strtolower($name), self::REDACT_HEADERS, true)
                ? '[[[redacted]]]'
                : $value;
        }

        return $redacted;
    }

    /**
     * @param array<string, list<string>> $headers
     *
     * @return array<string, string>
     */
    private function flattenHeaders(array $headers): array
    {
        $flat = [];
        foreach ($headers as $name => $values) {
            $flat[$name] = implode(', ', $values);
        }

        return $flat;
    }

    private function truncateBody(?string $body): ?string
    {
        if (null === $body) {
            return null;
        }

        $length = strlen($body);
        if ($length <= self::BODY_LOG_LIMIT) {
            return $body;
        }

        return substr($body, 0, self::BODY_LOG_LIMIT).sprintf('…[[[truncated, total length: %d]]]', $length);
    }
}
