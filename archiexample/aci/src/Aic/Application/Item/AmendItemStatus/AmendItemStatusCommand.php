<?php
declare(strict_types=1);

namespace Src\Aic\Application\Item\AmendItemStatus;

use Src\Shared\Application\CQRS\CommandInterface;

readonly class AmendItemStatusCommand implements CommandInterface
{
    public function __construct(
        private string $uuid,
        private int $version,
        private string $status,
    ) {}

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
