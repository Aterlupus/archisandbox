<?php

declare(strict_types=1);

namespace App\Tests\Unit\Core;

use LogicException;
use PHPUnit\Framework\TestCase;
use Src\Core\Set;

final class SetTest extends TestCase
{
    public function testIsAnyAndIsEvery(): void
    {
        self::assertTrue(Set::isAny([1, 2, 3], fn(int $n): bool => $n === 2));
        self::assertFalse(Set::isAny([1, 2, 3], fn(int $n): bool => $n === 9));
        self::assertTrue(Set::isEvery([2, 4, 6], fn(int $n): bool => 0 === $n % 2));
        self::assertFalse(Set::isEvery([2, 3, 6], fn(int $n): bool => 0 === $n % 2));
    }

    public function testGetOnly(): void
    {
        self::assertSame('solo', Set::getOnly(['solo']));
        $this->expectException(LogicException::class);
        Set::getOnly(['a', 'b']);
    }

    public function testGetOnlyRejectsEmpty(): void
    {
        $this->expectException(LogicException::class);
        Set::getOnly([]);
    }

    public function testFirstWhichAndNotEmpty(): void
    {
        self::assertSame(3, Set::getFirstWhich([0, 3, 5], fn(int $n): bool => $n > 0));
        self::assertNull(Set::getFirstWhich([0, 0], fn(int $n): bool => $n > 0));
        self::assertSame('x', Set::getFirstNotEmpty(['', null, 'x']));
    }

    public function testGetLastNullIfEmpty(): void
    {
        self::assertNull(Set::getLast([], true));
    }

    public function testSumApplyReplaceAndMap(): void
    {
        self::assertSame(6, Set::getSum([1, 2, 3], fn(int $n): int => $n));
        self::assertSame(['a' => 1, 'b' => 9], Set::applyValues(['a' => 1], ['b' => 9]));

        $set = ['old' => 1];
        Set::replaceKey($set, 'old', 'new');
        self::assertSame(['new' => 1], $set);

        $missing = [];
        Set::replaceKey($missing, 'gone', 'here', true);
        self::assertSame(['here' => null], $missing);

        self::assertSame(
            [1, 2],
            Set::dereference([['id' => 1], ['id' => 2]], 'id'),
        );
        self::assertSame(
            ['a' => 1, 'b' => 2],
            Set::mapKeysAndValues(['a', 'b'], fn(string $v): string => $v, fn(string $v, string $k): int => $k === 'a' ? 1 : 2),
        );
    }

    public function testRecursiveHelpers(): void
    {
        $tree = ['a' => 1, 'b' => ['c' => 2, 'd' => 3]];
        self::assertSame([2, 3], Set::getRecursivelyConditionally($tree, fn(mixed $v): bool => is_int($v) && $v > 1));
        self::assertSame(
            ['a' => 10, 'b' => ['c' => 20, 'd' => 3]],
            Set::replaceRecursivelyConditionally($tree, fn(mixed $v): bool => $v === 1 || $v === 2, [10, 20]),
        );
        self::assertSame(
            ['a' => 2, 'b' => ['c' => 4, 'd' => 6]],
            Set::replaceRecursivelyConditionally($tree, fn(mixed $v): bool => is_int($v), fn(int $v): int => $v * 2),
        );
    }

    public function testGetRandomSubset(): void
    {
        $subset = Set::getRandomSubset([1, 2, 3, 4], 2);
        self::assertCount(2, $subset);
        self::assertEmpty(array_diff($subset, [1, 2, 3, 4]));
    }
}
