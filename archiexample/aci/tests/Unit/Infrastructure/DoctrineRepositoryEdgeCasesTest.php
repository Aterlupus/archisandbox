<?php

declare(strict_types=1);

namespace App\Tests\Unit\Infrastructure;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use PHPUnit\Framework\TestCase;
use Src\Actor\Domain\Aggregate\Actor;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRole;
use Src\Actor\Infrastructure\Persistence\Doctrine\DoctrineActorItemRoleRepository;
use Src\Actor\Infrastructure\Persistence\Doctrine\DoctrineActorRepository;
use Src\Collection\Domain\Aggregate\Collection;
use Src\Collection\Infrastructure\Persistence\Doctrine\DoctrineCollectionRepository;

final class DoctrineRepositoryEdgeCasesTest extends TestCase
{
    public function testActorExistsByUuidWhenPresent(): void
    {
        $actor = $this->createStub(Actor::class);
        $ormRepository = $this->createMock(EntityRepository::class);
        $ormRepository->expects(self::once())
            ->method('findOneBy')
            ->with(['uuid' => 'aaaaaaaa-aaaa-aaaa-aaaa-aaaaaaaaaaaa'])
            ->willReturn($actor);

        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects(self::once())
            ->method('getRepository')
            ->with(Actor::class)
            ->willReturn($ormRepository);

        $repository = new DoctrineActorRepository($entityManager);

        self::assertTrue($repository->existsByUuid('aaaaaaaa-aaaa-aaaa-aaaa-aaaaaaaaaaaa'));
    }

    public function testCollectionExistsByUuidWhenPresent(): void
    {
        $collection = $this->createStub(Collection::class);
        $ormRepository = $this->createMock(EntityRepository::class);
        $ormRepository->expects(self::once())
            ->method('findOneBy')
            ->with(['uuid' => 'bbbbbbbb-bbbb-bbbb-bbbb-bbbbbbbbbbbb'])
            ->willReturn($collection);

        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects(self::once())
            ->method('getRepository')
            ->with(Collection::class)
            ->willReturn($ormRepository);

        $repository = new DoctrineCollectionRepository($entityManager);

        self::assertTrue($repository->existsByUuid('bbbbbbbb-bbbb-bbbb-bbbb-bbbbbbbbbbbb'));
    }

    public function testDeleteByActorAndItemIsNoOpWhenMissing(): void
    {
        $ormRepository = $this->createMock(EntityRepository::class);
        $ormRepository->expects(self::once())
            ->method('findOneBy')
            ->with([
                'actorUuid' => 'cccccccc-cccc-cccc-cccc-cccccccccccc',
                'itemUuid' => 'dddddddd-dddd-dddd-dddd-dddddddddddd',
            ])
            ->willReturn(null);

        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects(self::once())
            ->method('getRepository')
            ->with(ActorItemRole::class)
            ->willReturn($ormRepository);
        $entityManager->expects(self::never())->method('remove');
        $entityManager->expects(self::never())->method('flush');

        $repository = new DoctrineActorItemRoleRepository($entityManager);
        $repository->deleteByActorAndItem(
            'cccccccc-cccc-cccc-cccc-cccccccccccc',
            'dddddddd-dddd-dddd-dddd-dddddddddddd',
        );
    }
}
