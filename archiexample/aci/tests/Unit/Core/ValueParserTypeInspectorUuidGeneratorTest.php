<?php

declare(strict_types=1);

namespace App\Tests\Unit\Core;

use DateTime;
use PHPUnit\Framework\TestCase;
use Src\Core\TypeInspector;
use Src\Core\ValueParser;
use Src\Shared\Domain\UuidGenerator;

final class ValueParserTypeInspectorUuidGeneratorTest extends TestCase
{
    public function testValueParserDateTimeVariants(): void
    {
        self::assertNull(ValueParser::dateTime(null));
        $now = new DateTime('2024-01-02 03:04:05');
        self::assertSame($now, ValueParser::dateTime($now));
        $parsed = ValueParser::dateTime('2024-06-07 08:09:10');
        self::assertInstanceOf(DateTime::class, $parsed);
        self::assertSame('2024-06-07 08:09:10', $parsed->format('Y-m-d H:i:s'));
        self::assertSame([], ValueParser::dateTimes(null));
        $many = ValueParser::dateTimes(['2024-01-01 00:00:00', $now]);
        self::assertCount(2, $many);
        self::assertSame('true', ValueParser::serializeValue(true));
        self::assertSame('false', ValueParser::serializeValue(false));
        self::assertSame('null', ValueParser::serializeValue(null));
    }

    public function testTypeInspectorNames(): void
    {
        $object = new DateTime();
        self::assertSame('DateTime', TypeInspector::getShortClassName($object));
        self::assertSame(DateTime::class, TypeInspector::getFullClassName(DateTime::class));
        self::assertSame('integer', TypeInspector::getType(1));
        self::assertSame(DateTime::class, TypeInspector::getFullType($object));
    }

    public function testUuidGeneratorGenerateMany(): void
    {
        $uuids = UuidGenerator::generateMany(3);
        self::assertCount(3, $uuids);
        self::assertCount(3, array_unique($uuids));
        foreach ($uuids as $uuid) {
            self::assertMatchesRegularExpression(
                '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i',
                $uuid,
            );
        }
    }
}
