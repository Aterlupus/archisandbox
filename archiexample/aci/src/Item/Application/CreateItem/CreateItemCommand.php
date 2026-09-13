<?php
declare(strict_types=1);

namespace Src\Item\Application\CreateItem;

use Src\Item\Infrastructure\Http\Request\CreateItemRequest;
use Src\Shared\Application\CQRS\CommandInterface;

readonly class CreateItemCommand implements CommandInterface
{
    public function __construct(
        private string $uuid,
        private string $name,
        private string $description,
        private string $status,
        private string $type,
    ) {}

    public static function createFromUuidAndRequest(string $uuid, CreateItemRequest $request): self
    {
        return new self(
            $uuid,
            $request->name,
            $request->description,
            $request->status,
            $request->type,
        );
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

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getType(): string
    {
        return $this->type;
    }
}
