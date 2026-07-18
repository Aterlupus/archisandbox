<?php
declare(strict_types=1);

namespace Src\Aic\Application\Item\DeleteItem;

use Src\Shared\Application\CQRS\CommandInterface;

readonly class DeleteItemCommand implements CommandInterface
{
    public function __construct(
        private string $uuid,
        private int $version,
    ) {}

    public function getUuid(): string
    {
        return $this->uuid;
    }

    public function getVersion(): int
    {
        return $this->version;
    }
}
