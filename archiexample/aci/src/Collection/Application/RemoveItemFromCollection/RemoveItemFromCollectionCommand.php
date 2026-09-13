<?php
declare(strict_types=1);

namespace Src\Collection\Application\RemoveItemFromCollection;

use Src\Collection\Infrastructure\Http\Request\RemoveItemFromCollectionRequest;
use Src\Shared\Application\CQRS\CommandInterface;

readonly class RemoveItemFromCollectionCommand implements CommandInterface
{
    public function __construct(
        private string $uuid,
        private int $version,
        private string $itemUuid,
    ) {}

    public static function createFromUuidAndItemUuidAndRequest(
        string $uuid,
        string $itemUuid,
        RemoveItemFromCollectionRequest $request,
    ): self {
        return new self($uuid, $request->version, $itemUuid);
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
