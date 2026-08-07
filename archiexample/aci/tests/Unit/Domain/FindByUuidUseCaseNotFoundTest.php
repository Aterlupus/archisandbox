<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain;

use PHPUnit\Framework\TestCase;
use Src\Actor\Domain\Aggregate\ActorUuid;
use Src\Actor\Domain\Repository\ActorItemRoleRepositoryInterface;
use Src\Actor\Domain\Repository\ActorRepositoryInterface;
use Src\Actor\Domain\UseCase\FindActorByUuid\FindActorByUuidUseCase;
use Src\Actor\Domain\UseCase\FindActorItemRoleByActorAndItem\FindActorItemRoleByActorAndItemUseCase;
use Src\Collection\Domain\Aggregate\CollectionUuid;
use Src\Collection\Domain\Repository\CollectionRepositoryInterface;
use Src\Collection\Domain\UseCase\FindCollectionByUuid\FindCollectionByUuidUseCase;
use Src\Item\Domain\Aggregate\ItemUuid;
use Src\Item\Domain\Repository\ItemRepositoryInterface;
use Src\Item\Domain\UseCase\FindItemByUuid\FindItemByUuidUseCase;
use Src\Shared\Domain\UseCase\Exception\EntityNotFoundByUuidException;

final class FindByUuidUseCaseNotFoundTest extends TestCase
{
    public function testFindActorByUuidThrowsWhenMissing(): void
    {
        $uuid = ActorUuid::create('11111111-1111-1111-1111-111111111111');
        $repository = $this->createMock(ActorRepositoryInterface::class);
        $repository->expects(self::once())
            ->method('findByUuid')
            ->with($uuid->getValue())
            ->willReturn(null);

        $this->expectException(EntityNotFoundByUuidException::class);
        (new FindActorByUuidUseCase($repository))->find($uuid);
    }

    public function testFindItemByUuidThrowsWhenMissing(): void
    {
        $uuid = ItemUuid::create('22222222-2222-2222-2222-222222222222');
        $repository = $this->createMock(ItemRepositoryInterface::class);
        $repository->expects(self::once())
            ->method('findByUuid')
            ->with($uuid->getValue())
            ->willReturn(null);

        $this->expectException(EntityNotFoundByUuidException::class);
        (new FindItemByUuidUseCase($repository))->find($uuid);
    }

    public function testFindCollectionByUuidThrowsWhenMissing(): void
    {
        $uuid = CollectionUuid::create('33333333-3333-3333-3333-333333333333');
        $repository = $this->createMock(CollectionRepositoryInterface::class);
        $repository->expects(self::once())
            ->method('findByUuid')
            ->with($uuid->getValue())
            ->willReturn(null);

        $this->expectException(EntityNotFoundByUuidException::class);
        (new FindCollectionByUuidUseCase($repository))->find($uuid);
    }

    public function testFindActorItemRoleThrowsWhenMissing(): void
    {
        $actorUuid = ActorUuid::create('44444444-4444-4444-4444-444444444444');
        $itemUuid = ItemUuid::create('55555555-5555-5555-5555-555555555555');
        $repository = $this->createMock(ActorItemRoleRepositoryInterface::class);
        $repository->expects(self::once())
            ->method('findByActorAndItem')
            ->with($actorUuid->getValue(), $itemUuid->getValue())
            ->willReturn(null);

        $this->expectException(EntityNotFoundByUuidException::class);
        (new FindActorItemRoleByActorAndItemUseCase($repository))->find($actorUuid, $itemUuid);
    }
}
