<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci\Assert;

use App\Tests\Api\Framework\Probe\AciEntityProbe;
use App\Tests\Api\Framework\Probe\EntityProbeInterface;
use PHPUnit\Framework\Assert;

final readonly class ActorItemRoleStoreAssert
{
    public function __construct(private EntityProbeInterface $entityProbe)
    {
    }

    public function assertStored(string $actorUuid, string $itemUuid, string $expectedRole): void
    {
        Assert::assertInstanceOf(AciEntityProbe::class, $this->entityProbe);
        $assignment = $this->entityProbe->findByActorAndItem($actorUuid, $itemUuid);
        Assert::assertNotNull($assignment);
        Assert::assertSame($expectedRole, $assignment->getRole()->getValue());
    }

    public function assertNotStored(string $actorUuid, string $itemUuid): void
    {
        Assert::assertInstanceOf(AciEntityProbe::class, $this->entityProbe);
        $assignment = $this->entityProbe->findByActorAndItem($actorUuid, $itemUuid);
        Assert::assertNull($assignment);
    }
}
