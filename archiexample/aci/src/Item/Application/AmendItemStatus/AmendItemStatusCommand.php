<?php
declare(strict_types=1);

namespace Src\Item\Application\AmendItemStatus;

use Src\Item\Infrastructure\Http\Request\AmendItemStatusRequest;
use Src\Shared\Application\CQRS\CommandInterface;

readonly class AmendItemStatusCommand implements CommandInterface
{
    public function __construct(
        private string $uuid,
        private int $version,
        private string $status,
    ) {}

    public static function createFromUuidAndRequest(string $uuid, AmendItemStatusRequest $request): self
    {
        return new self($uuid, $request->version, $request->status);
    }

    public function getUuid(): string
    {
        return $this->uuid;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    public function getStatus(): string
    {
        return $this->status;
    }
}
