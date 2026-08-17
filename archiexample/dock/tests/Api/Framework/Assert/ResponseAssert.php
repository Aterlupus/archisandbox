<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Assert;

use App\Tests\Api\Framework\Act\ApiResult;
use PHPUnit\Framework\Assert;

final class ResponseAssert
{
    public static function assertStatus(ApiResult $result, int $expectedStatus): void
    {
        $actualStatus = $result->getStatusCode();

        if ($actualStatus !== $expectedStatus) {
            Assert::fail(sprintf(
                "Expected HTTP status %d, got %d.\n\n%s",
                $expectedStatus,
                $actualStatus,
                UnexpectedResponseFormatter::format($result),
            ));
        }
    }

    public static function assertNoContent(ApiResult $result): void
    {
        self::assertStatus($result, 204);
        Assert::assertSame('', $result->getRawBody());
    }

    public static function assertJsonContentType(ApiResult $result): void
    {
        $contentType = $result->getHeader('content-type');
        Assert::assertNotNull($contentType);
        Assert::assertStringStartsWith('application/json', $contentType);
    }

    public static function assertError(ApiResult $result, int $expectedStatus, ?string $expectedMessage = null): void
    {
        self::assertStatus($result, $expectedStatus);

        $content = $result->getJsonBody();
        Assert::assertIsArray($content);
        Assert::assertArrayHasKey('error', $content);

        if ($expectedMessage !== null) {
            Assert::assertSame($expectedMessage, $content['error']);
        }
    }

    public static function assertErrorContains(ApiResult $result, int $expectedStatus, string $expectedSubstring): void
    {
        self::assertStatus($result, $expectedStatus);

        $content = $result->getJsonBody();
        Assert::assertIsArray($content);
        Assert::assertArrayHasKey('error', $content);
        Assert::assertStringContainsString($expectedSubstring, (string) $content['error']);
    }
}
