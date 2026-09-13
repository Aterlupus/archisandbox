<?php
declare(strict_types=1);

namespace Src\Actor\Infrastructure\Http\Request;

final readonly class RemoveActorItemRoleRequest
{
    public function __construct(
        public int $version,
    ) {}
}
