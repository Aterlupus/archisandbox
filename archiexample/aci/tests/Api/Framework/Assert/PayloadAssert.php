<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Assert;

use PHPUnit\Framework\Assert;

final class PayloadAssert
{
    public static function assertHasList(array $payload, string $key, int $expectedCount): void
    {
        Assert::assertArrayHasKey($key, $payload);
        Assert::assertIsArray($payload[$key]);
        Assert::assertCount($expectedCount, $payload[$key]);
    }

    public static function assertHasInt(array $payload, string $key, int $expected): void
    {
        Assert::assertArrayHasKey($key, $payload);
        Assert::assertSame($expected, $payload[$key]);
    }
}
