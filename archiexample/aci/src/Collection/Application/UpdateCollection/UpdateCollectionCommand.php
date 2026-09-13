<?php
declare(strict_types=1);

namespace Src\Collection\Application\UpdateCollection;

use Src\Collection\Infrastructure\Http\Request\UpdateCollectionRequest;
use Src\Shared\Application\CQRS\CommandInterface;

readonly class UpdateCollectionCommand implements CommandInterface
{
    public function __construct(
        private string $uuid,
        private int $version,
        private string $name,
        private string $description,
    ) {}

    public static function createFromUuidAndRequest(string $uuid, UpdateCollectionRequest $request): self
    {
        return new self($uuid, $request->version, $request->name, $request->description);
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
}
