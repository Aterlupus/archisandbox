<?php
declare(strict_types=1);

namespace Src\Collection\Application\CreateCollection;

use Src\Collection\Infrastructure\Http\Request\CreateCollectionRequest;
use Src\Shared\Application\CQRS\CommandInterface;

readonly class CreateCollectionCommand implements CommandInterface
{
    public function __construct(
        private string $uuid,
        private string $name,
        private string $description,
    ) {}

    public static function createFromUuidAndRequest(string $uuid, CreateCollectionRequest $request): self
    {
        return new self($uuid, $request->name, $request->description);
    }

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
}
