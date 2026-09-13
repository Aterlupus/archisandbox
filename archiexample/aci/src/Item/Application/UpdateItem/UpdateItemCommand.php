<?php
declare(strict_types=1);

namespace Src\Item\Application\UpdateItem;

use Src\Item\Infrastructure\Http\Request\UpdateItemRequest;
use Src\Shared\Application\CQRS\CommandInterface;

readonly class UpdateItemCommand implements CommandInterface
{
    public function __construct(
        private string $uuid,
        private int $version,
        private string $name,
        private string $description,
        private string $status,
        private string $type,
    ) {}

    public static function createFromUuidAndRequest(string $uuid, UpdateItemRequest $request): self
    {
        return new self(
            $uuid,
            $request->version,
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

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getType(): string
    {
        return $this->type;
    }
}
