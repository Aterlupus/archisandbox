<?php

declare(strict_types=1);

namespace App\Tests\Unit\Core;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Src\Core\StringParser;

final class StringParserTest extends TestCase
{
    public function testContainsAndContainsAny(): void
    {
        self::assertTrue(StringParser::contains('foobar', 'oba'));
        self::assertFalse(StringParser::contains('foobar', 'baz'));
        self::assertTrue(StringParser::containsAny('foobar', ['baz', 'foo']));
        self::assertFalse(StringParser::containsAny('foobar', ['baz', 'qux']));
    }

    public function testStartsEndsAndSurrounded(): void
    {
        self::assertTrue(StringParser::startsWith('foobar', 'foo'));
        self::assertFalse(StringParser::startsWith('foobar', 'bar'));
        self::assertTrue(StringParser::endsWith('foobar', 'bar'));
        self::assertTrue(StringParser::endsWith('foobar', ''));
        self::assertFalse(StringParser::endsWith('foobar', 'foo'));
        self::assertTrue(StringParser::isSurroundedBy('"foo"', '"'));
        self::assertFalse(StringParser::isSurroundedBy('foo"', '"'));
    }

    public function testTrimUpToFirstOccurrenceWithoutMatch(): void
    {
        self::assertSame('foobar', StringParser::trimUpToFirstOccurrence('foobar', ':'));
    }

    public function testReplaceExplodeAndRegex(): void
    {
        $count = 0;
        self::assertSame('a&amp;b', StringParser::replaceWithHtmlEntities('a&b', ['&'], $count));
        self::assertSame(1, $count);
        self::assertSame(['a', 'b'], StringParser::getExplodedTrimmed(',', ' a , b '));
        self::assertSame(['a.b', 'c'], StringParser::explodeByLast('.', 'a.b.c'));
        self::assertSame(['no-dot', null], StringParser::explodeByLast('.', 'no-dot'));
        self::assertSame(['ab12', 'ab', '12'], StringParser::getRegexMatches('ab12', '/(ab)(\d+)/'));
    }

    public function testAssertIsStringRejectsNonString(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('is not string');
        StringParser::assertIsString(1.5);
    }
}
