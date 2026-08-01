<?php
declare(strict_types=1);

namespace Src\Item\Application\GetItemByUuid;

use Src\Shared\Application\CQRS\QueryInterface;

readonly class GetItemByUuidQuery implements QueryInterface
{
    public function __construct(
        private string $uuid,
    ) {}

    public function getUuid(): string
    {
        return $this->uuid;
    }
}
