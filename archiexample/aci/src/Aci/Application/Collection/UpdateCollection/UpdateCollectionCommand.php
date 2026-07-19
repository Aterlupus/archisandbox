<?php
declare(strict_types=1);

namespace Src\Aci\Application\Collection\UpdateCollection;

use Src\Shared\Application\CQRS\CommandInterface;

readonly class UpdateCollectionCommand implements CommandInterface
{
    public function __construct(
        private string $uuid,
        private int $version,
        private string $name,
        private string $description,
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
}
