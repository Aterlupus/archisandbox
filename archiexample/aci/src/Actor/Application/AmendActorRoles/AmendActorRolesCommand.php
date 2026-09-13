<?php
declare(strict_types=1);

namespace Src\Actor\Application\AmendActorRoles;

use Src\Actor\Infrastructure\Http\Request\AmendActorRolesRequest;
use Src\Shared\Application\CQRS\CommandInterface;

readonly class AmendActorRolesCommand implements CommandInterface
{
    /**
     * @param string[] $roles
     */
    public function __construct(
        private string $uuid,
        private int $version,
        private array $roles,
    ) {}

    public static function createFromUuidAndRequest(string $uuid, AmendActorRolesRequest $request): self
    {
        return new self($uuid, $request->version, $request->roles);
    }

    public function getUuid(): string
    {
        return $this->uuid;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    /**
     * @return string[]
     */
    public function getRoles(): array
    {
        return $this->roles;
    }
}
