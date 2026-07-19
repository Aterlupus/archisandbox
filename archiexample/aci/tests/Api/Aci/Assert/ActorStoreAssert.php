<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci\Assert;

use App\Tests\Api\Framework\Assert\EntityStoreAssert;
use App\Tests\Api\Framework\Probe\EntityProbeInterface;
use PHPUnit\Framework\Assert;
use Src\Aci\Domain\Aggregate\Actor\Actor;

final readonly class ActorStoreAssert
{
    public function __construct(private EntityProbeInterface $entityProbe)
    {
    }

    /**
     * @param string[] $expectedRoles
     */
    public function assertStored(
        string $uuid,
        string $expectedName,
        string $expectedDescription,
        string $expectedType,
        array $expectedRoles,
        int $expectedVersion = 1,
    ): void {
        $actor = (new EntityStoreAssert($this->entityProbe))->findOneByUuid(Actor::class, $uuid);
        Assert::assertInstanceOf(Actor::class, $actor);
        Assert::assertSame($expectedName, $actor->getName()->getValue());
        Assert::assertSame($expectedDescription, $actor->getDescription()->getValue());
        Assert::assertSame($expectedType, $actor->getType()->getValue());
        Assert::assertSame($expectedRoles, $actor->getRoles()->getValue());
        Assert::assertSame($expectedVersion, $actor->getVersion()->getValue());
    }

    public function assertCount(int $expectedCount): void
    {
        (new EntityStoreAssert($this->entityProbe))->assertCount(Actor::class, $expectedCount);
    }

    public function assertDeleted(string $uuid): void
    {
        $actor = (new EntityStoreAssert($this->entityProbe))->findOneByUuid(Actor::class, $uuid);
        Assert::assertNull($actor);
    }
}
