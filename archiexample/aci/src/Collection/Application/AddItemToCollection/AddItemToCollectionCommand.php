<?php
declare(strict_types=1);

namespace Src\Collection\Application\AddItemToCollection;

use Src\Collection\Infrastructure\Http\Request\AddItemToCollectionRequest;
use Src\Shared\Application\CQRS\CommandInterface;

readonly class AddItemToCollectionCommand implements CommandInterface
{
    public function __construct(
        private string $uuid,
        private int $version,
        private string $itemUuid,
    ) {}

    public static function createFromUuidAndRequest(string $uuid, AddItemToCollectionRequest $request): self
    {
        return new self($uuid, $request->version, $request->itemUuid);
    }

    public function getUuid(): string
    {
        return $this->uuid;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    public function getItemUuid(): string
    {
        return $this->itemUuid;
    }
}
