<?php

declare(strict_types=1);

namespace App\Tests\Api\Collection\Assert;

use App\Tests\Api\Framework\Assert\EntityStoreAssert;
use App\Tests\Api\Framework\Probe\EntityProbeInterface;
use PHPUnit\Framework\Assert;
use Src\Collection\Domain\Aggregate\Collection;

final readonly class CollectionStoreAssert
{
    public function __construct(private EntityProbeInterface $entityProbe)
    {
    }

    public function assertStored(
        string $uuid,
        string $expectedName,
        string $expectedDescription,
        array $expectedItemUuids = [],
        int $expectedVersion = 1,
    ): void {
        $collection = (new EntityStoreAssert($this->entityProbe))->findOneByUuid(Collection::class, $uuid);
        Assert::assertInstanceOf(Collection::class, $collection);
        Assert::assertSame($expectedName, $collection->getName()->getValue());
        Assert::assertSame($expectedDescription, $collection->getDescription()->getValue());
        Assert::assertSame($expectedItemUuids, $collection->getItemUuids()->getValue());
        Assert::assertSame($expectedVersion, $collection->getVersion()->getValue());
    }

    public function assertCount(int $expectedCount): void
    {
        (new EntityStoreAssert($this->entityProbe))->assertCount(Collection::class, $expectedCount);
    }

    public function assertDeleted(string $uuid): void
    {
        $collection = (new EntityStoreAssert($this->entityProbe))->findOneByUuid(Collection::class, $uuid);
        Assert::assertNull($collection);
    }
}
