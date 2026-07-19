<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci\Assert;

use App\Tests\Api\Framework\Assert\EntityStoreAssert;
use App\Tests\Api\Framework\Probe\EntityProbeInterface;
use PHPUnit\Framework\Assert;
use Src\Aci\Domain\Aggregate\Item\Item;

final readonly class ItemStoreAssert
{
    public function __construct(private EntityProbeInterface $entityProbe)
    {
    }

    public function assertStored(
        string $uuid,
        string $expectedName,
        string $expectedDescription,
        string $expectedStatus,
        string $expectedType,
        int $expectedVersion = 1,
    ): void {
        $item = (new EntityStoreAssert($this->entityProbe))->findOneByUuid(Item::class, $uuid);
        Assert::assertInstanceOf(Item::class, $item);
        Assert::assertSame($expectedName, $item->getName()->getValue());
        Assert::assertSame($expectedDescription, $item->getDescription()->getValue());
        Assert::assertSame($expectedStatus, $item->getStatus()->getValue());
        Assert::assertSame($expectedType, $item->getType()->getValue());
        Assert::assertSame($expectedVersion, $item->getVersion()->getValue());
    }

    public function assertCount(int $expectedCount): void
    {
        (new EntityStoreAssert($this->entityProbe))->assertCount(Item::class, $expectedCount);
    }

    public function assertDeleted(string $uuid): void
    {
        $item = (new EntityStoreAssert($this->entityProbe))->findOneByUuid(Item::class, $uuid);
        Assert::assertNull($item);
    }
}
