<?php
declare(strict_types=1);

namespace Src\Item\Application\DeleteItem;

use Src\Item\Infrastructure\Http\Request\DeleteItemRequest;
use Src\Shared\Application\CQRS\CommandInterface;

readonly class DeleteItemCommand implements CommandInterface
{
    public function __construct(
        private string $uuid,
        private int $version,
    ) {}

    public static function createFromUuidAndRequest(string $uuid, DeleteItemRequest $request): self
    {
        return new self($uuid, $request->version);
    }

    public function getUuid(): string
    {
        return $this->uuid;
    }

    public function getVersion(): int
    {
        return $this->version;
    }
}
