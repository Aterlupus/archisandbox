<?php
declare(strict_types=1);

namespace Src\Actor\Application\UpdateActor;

use Src\Actor\Infrastructure\Http\Request\UpdateActorRequest;
use Src\Shared\Application\CQRS\CommandInterface;

readonly class UpdateActorCommand implements CommandInterface
{
    /**
     * @param string[] $roles
     */
    public function __construct(
        private string $uuid,
        private int $version,
        private string $name,
        private string $description,
        private string $type,
        private array $roles,
    ) {}

    public static function createFromUuidAndRequest(string $uuid, UpdateActorRequest $request): self
    {
        return new self(
            $uuid,
            $request->version,
            $request->name,
            $request->description,
            $request->type,
            $request->roles,
        );
    }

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

    /**
     * @return string[]
     */
    public function getRoles(): array
    {
        return $this->roles;
    }
}
