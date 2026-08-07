<?php

declare(strict_types=1);

namespace App\Tests\Unit\Core\Map;

use PHPUnit\Framework\TestCase;
use Src\Core\Map\AbstractMap;

final class AbstractMapTest extends TestCase
{
    public function testHasValueCountAndAssertKnownValues(): void
    {
        /** @var AbstractMap $map */
        $map = new class extends AbstractMap {
            protected static function loadAllValues(): array
            {
                return ['owner', 'viewer', 'producer', 'consumer'];
            }
        }::class;

        self::assertTrue($map::hasValue('owner'));
        self::assertFalse($map::hasValue('nope'));
        self::assertSame(4, $map::count());
        self::assertContains('viewer', $map::getValues());

        $map::assertHasValue('consumer');
        $map::assertHasValues(['owner', 'producer']);
        $this->addToAssertionCount(2);
    }
}
