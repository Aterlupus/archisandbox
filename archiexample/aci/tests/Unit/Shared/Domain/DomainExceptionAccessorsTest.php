<?php

declare(strict_types=1);

namespace App\Tests\Unit\Shared\Domain;

use PHPUnit\Framework\TestCase;
use Src\Actor\Domain\Aggregate\Actor;
use Src\Actor\Domain\Aggregate\ActorUuid;
use Src\Shared\Domain\Exception\VersionMismatchException;
use Src\Shared\Domain\UseCase\Exception\EntityNotFoundByUuidException;

final class DomainExceptionAccessorsTest extends TestCase
{
    public function testVersionMismatchExceptionAccessors(): void
    {
        $exception = new VersionMismatchException(Actor::class, 2, 1);

        self::assertSame(Actor::class, $exception->getEntityClass());
        self::assertSame(2, $exception->getExpectedVersion());
        self::assertSame(1, $exception->getActualVersion());
        self::assertStringContainsString('Version mismatch', $exception->getMessage());
    }

    public function testEntityNotFoundByUuidExceptionAccessor(): void
    {
        $uuid = ActorUuid::create('11111111-1111-1111-1111-111111111111');
        $exception = new EntityNotFoundByUuidException(Actor::class, $uuid);

        self::assertSame($uuid, $exception->getEntityUuid());
    }
}
