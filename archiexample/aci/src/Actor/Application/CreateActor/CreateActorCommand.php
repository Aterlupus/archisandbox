<?php
declare(strict_types=1);

namespace Src\Actor\Application\CreateActor;

use Src\Shared\Application\CQRS\CommandInterface;

readonly class CreateActorCommand implements CommandInterface
{
    /**
     * @param string[] $roles
     */
    public function __construct(
        private string $uuid,
        private string $name,
        private string $description,
        private string $type,
        private array $roles,
    ) {}

    public function getUuid(): string
    {
        return $this->uuid;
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

    /**
     * @return string[]
     */
    public function getRoles(): array
    {
        return $this->roles;
    }
}
