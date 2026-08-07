<?php

declare(strict_types=1);

namespace App\Tests\Unit\Core\Map;

use PHPUnit\Framework\TestCase;
use Src\Actor\Domain\Data\ActorRoleMap;

final class AbstractMapTest extends TestCase
{
    public function testHasValueCountAndAssertKnownValues(): void
    {
        self::assertTrue(ActorRoleMap::hasValue(ActorRoleMap::OWNER));
        self::assertFalse(ActorRoleMap::hasValue('nope'));
        self::assertSame(4, ActorRoleMap::count());
        self::assertContains(ActorRoleMap::VIEWER, ActorRoleMap::getValues());

        ActorRoleMap::assertHasValue(ActorRoleMap::CONSUMER);
        ActorRoleMap::assertHasValues([ActorRoleMap::OWNER, ActorRoleMap::PRODUCER]);
        $this->addToAssertionCount(2);
    }
}
