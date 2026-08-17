<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Act;

use App\Tests\Api\Framework\ApiTestCase;
use JsonException;

/**
 * Single entry point for API test HTTP traffic.
 *
 * Enable built-in dumps via `.env.test`:
 *   API_TEST_DUMP_HTTP=1
 *
 * Or for a one-off run:
 *   API_TEST_DUMP_HTTP=1 ./vendor/bin/phpunit tests/Api/...
 *   HttpApiTunnel::enableDebug();
 *
 * Custom dump/hook (e.g. dump(), logger, breakpoint):
 *   HttpApiTunnel::setExchangeListener(static function (HttpApiExchange $exchange): void {
 *       dump($exchange->method, $exchange->uri, $exchange->requestBody, $exchange->result->getJsonBody());
 *   });
 */
final class HttpApiTunnel
{
    private static bool $debugEnabled = false;

    /** @var null|callable(HttpApiExchange): void */
    private static $exchangeListener = null;

    public static function enableDebug(): void
    {
        self::$debugEnabled = true;
    }

    public static function disableDebug(): void
    {
        self::$debugEnabled = false;
    }

    /** @param null|callable(HttpApiExchange): void $listener */
    public static function setExchangeListener(?callable $listener): void
    {
        self::$exchangeListener = $listener;
    }

    public static function isDebugEnabled(): bool
    {
        if (self::$debugEnabled) {
            return true;
        }

        $flag = $_ENV['API_TEST_DUMP_HTTP'] ?? $_SERVER['API_TEST_DUMP_HTTP'] ?? getenv('API_TEST_DUMP_HTTP');

        return filter_var($flag, FILTER_VALIDATE_BOOL);
    }

    /**
     * @param array<string, mixed>  $payload
     * @param array<string, string> $headers
     */
    public function exchange(
        ApiTestCase $testCase,
        string $method,
        string $uri,
        array $payload = [],
        array $headers = [],
    ): ApiResult {
        $client = $testCase->getHttpClient();

        $client->setServerParameters(array_merge([
            'HTTP_ACCEPT' => 'application/json',
            'CONTENT_TYPE' => 'application/json',
        ], $headers));

        if ($payload === [] && in_array($method, ['GET', 'DELETE'], true)) {
            $client->request($method, $uri);
        } else {
            $client->request(
                $method,
                $uri,
                server: ['CONTENT_TYPE' => 'application/json'],
                content: json_encode($payload, JSON_THROW_ON_ERROR),
            );
        }

        $result = new ApiResult($client->getResponse());
        $exchange = new HttpApiExchange($method, $uri, $payload, $headers, $result);

        if (null !== self::$exchangeListener) {
            (self::$exchangeListener)($exchange);
        }

        if (self::isDebugEnabled()) {
            self::dumpExchange($exchange);
        }

        return $result;
    }

    private static function dumpExchange(HttpApiExchange $exchange): void
    {
        $requestBody = $exchange->requestBody === []
            ? '(empty)'
            : self::encodePretty($exchange->requestBody);

        $responseBody = self::encodePretty($exchange->result->getJsonBody());

        $lines = [
            '',
            sprintf('── HTTP %s %s ──', $exchange->method, $exchange->uri),
            'Request body:',
            $requestBody,
            sprintf('Status: %d', $exchange->result->getStatusCode()),
            'Response body:',
            $responseBody,
            '',
        ];

        fwrite(STDERR, implode(PHP_EOL, $lines));
    }

    private static function encodePretty(mixed $value): string
    {
        try {
            return json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return (string) $value;
        }
    }
}
