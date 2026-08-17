<?php
declare(strict_types=1);

namespace Src\Shared\Domain\Exception;

use RuntimeException;

class VersionMismatchException extends RuntimeException
{
    public function __construct(
        private readonly string $entityClass,
        private readonly int $expectedVersion,
        private readonly int $actualVersion,
    ) {
        parent::__construct(sprintf(
            'Version mismatch for %s: expected %d, got %d.',
            $entityClass,
            $expectedVersion,
            $actualVersion,
        ));
    }

    public function getEntityClass(): string
    {
        return $this->entityClass;
    }

    public function getExpectedVersion(): int
    {
        return $this->expectedVersion;
    }

    public function getActualVersion(): int
    {
        return $this->actualVersion;
    }
}
