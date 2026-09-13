<?php
declare(strict_types=1);

namespace Src\Actor\Application\SetActorItemRole;

use Src\Actor\Infrastructure\Http\Request\SetActorItemRoleRequest;
use Src\Shared\Application\CQRS\CommandInterface;

readonly class SetActorItemRoleCommand implements CommandInterface
{
    public function __construct(
        private string $uuid,
        private int $version,
        private string $itemUuid,
        private string $role,
    ) {}

    public static function createFromUuidAndItemUuidAndRequest(
        string $uuid,
        string $itemUuid,
        SetActorItemRoleRequest $request,
    ): self {
        return new self($uuid, $request->version, $itemUuid, $request->role);
    }

    public function getUuid(): string
    {
        return $this->uuid;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    public function getItemUuid(): string
    {
        return $this->itemUuid;
    }

    public function getRole(): string
    {
        return $this->role;
    }
}
