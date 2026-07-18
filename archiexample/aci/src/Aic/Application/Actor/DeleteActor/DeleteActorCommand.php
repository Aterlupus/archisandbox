<?php
declare(strict_types=1);

namespace Src\Aic\Application\Actor\DeleteActor;

use Src\Shared\Application\CQRS\CommandInterface;

readonly class DeleteActorCommand implements CommandInterface
{
    public function __construct(
        private string $uuid,
        private int $version,
    ) {}

    public function getUuid(): string
    {
        return $this->uuid;
    }

    public function getVersion(): int
    {
        return $this->version;
    }
}
