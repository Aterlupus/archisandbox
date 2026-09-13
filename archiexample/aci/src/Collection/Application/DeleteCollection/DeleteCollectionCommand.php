<?php
declare(strict_types=1);

namespace Src\Collection\Application\DeleteCollection;

use Src\Collection\Infrastructure\Http\Request\DeleteCollectionRequest;
use Src\Shared\Application\CQRS\CommandInterface;

readonly class DeleteCollectionCommand implements CommandInterface
{
    public function __construct(
        private string $uuid,
        private int $version,
    ) {}

    public static function createFromUuidAndRequest(string $uuid, DeleteCollectionRequest $request): self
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
