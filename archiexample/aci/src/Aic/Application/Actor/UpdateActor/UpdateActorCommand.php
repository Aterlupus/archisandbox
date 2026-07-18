<?php
declare(strict_types=1);

namespace Src\Aic\Application\Actor\UpdateActor;

use Src\Shared\Application\CQRS\CommandInterface;

readonly class UpdateActorCommand implements CommandInterface
{
    public function __construct(
        private string $uuid,
        private int $version,
        private string $name,
        private string $description,
        private string $type,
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

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getRoles(): array
    {
        return $this->roles;
    }
}
