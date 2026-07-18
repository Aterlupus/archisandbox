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

    public static function assertErrors(ApiResult $result, array $expectedErrors): void
    {
        $content = $result->getJsonBody();
        Assert::assertIsArray($content);
        Assert::assertArrayHasKey('errors', $content);
        Assert::assertArrayHasKey('count', $content);
        Assert::assertCount(count($expectedErrors), $content['errors']);
        Assert::assertSame(count($expectedErrors), $content['count']);

        foreach ($expectedErrors as $index => $expectedError) {
            Assert::assertSame($expectedError, $content['errors'][$index]['message']);
        }
    }

    /**
     * @param list<string> $expectedFields
     */
    public static function assertValidationErrors(ApiResult $result, array $expectedFields): void
    {
        $content = $result->getJsonBody();
        Assert::assertIsArray($content);
        Assert::assertArrayHasKey('errors', $content);
        Assert::assertIsArray($content['errors']);

        foreach ($expectedFields as $field) {
            Assert::assertArrayHasKey($field, $content['errors'], sprintf('Expected validation error for field "%s".', $field));
            Assert::assertNotEmpty($content['errors'][$field]);
        }
    }

    /**
     * @param list<string> $expectedFields
     */
    public static function assertSessionHasValidationErrors(ApiResult $result, array $expectedFields): void
    {
        $result->getTestResponse()->assertSessionHasErrors($expectedFields);
    }

    public static function assertUnauthorized(ApiResult $result): void
    {
        self::assertStatus($result, 401);

        $content = $result->getJsonBody();
        Assert::assertIsArray($content);
        Assert::assertArrayHasKey('message', $content);
    }
}
