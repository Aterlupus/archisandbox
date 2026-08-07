<?php

declare(strict_types=1);

namespace App\Tests\Unit\Shared\Domain;

use PHPUnit\Framework\TestCase;
use Src\Shared\Domain\Exception\VersionMismatchException;
use Src\Shared\Domain\UseCase\Exception\EntityNotFoundByUuidException;
use Src\Shared\Domain\ValueObject\String\Uuid\AbstractUuidValueObject;

final class DomainExceptionAccessorsTest extends TestCase
{
    public function testVersionMismatchExceptionAccessors(): void
    {
        $entityClass = (new class {})::class;
        $exception = new VersionMismatchException($entityClass, 2, 1);

        self::assertSame($entityClass, $exception->getEntityClass());
        self::assertSame(2, $exception->getExpectedVersion());
        self::assertSame(1, $exception->getActualVersion());
        self::assertStringContainsString('Version mismatch', $exception->getMessage());
    }

    public function testEntityNotFoundByUuidExceptionAccessor(): void
    {
        $uuidClass = (new readonly class('11111111-1111-1111-1111-111111111111') extends AbstractUuidValueObject {})::class;
        $uuid = $uuidClass::create('11111111-1111-1111-1111-111111111111');
        $entityClass = (new class {})::class;
        $exception = new EntityNotFoundByUuidException($entityClass, $uuid);

        self::assertSame($uuid, $exception->getEntityUuid());
    }
}
