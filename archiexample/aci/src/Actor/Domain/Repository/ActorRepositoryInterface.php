<?php
declare(strict_types=1);

namespace Src\Actor\Domain\Repository;

use Src\Actor\Domain\Aggregate\Actor;

interface ActorRepositoryInterface
{
    public function save(Actor $actor): void;

    public function findByUuid(string $uuid): ?Actor;

    public function delete(Actor $actor): void;

    public function existsByUuid(string $uuid): bool;

    public function hasItemRoleAssignments(string $actorUuid): bool;
}
