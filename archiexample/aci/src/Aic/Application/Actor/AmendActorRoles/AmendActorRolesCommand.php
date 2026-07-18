<?php
declare(strict_types=1);

namespace Src\Aic\Application\Actor\AmendActorRoles;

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
