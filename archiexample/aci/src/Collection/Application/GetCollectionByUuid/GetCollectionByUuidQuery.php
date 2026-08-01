<?php
declare(strict_types=1);

namespace Src\Collection\Application\GetCollectionByUuid;

use Src\Shared\Application\CQRS\QueryInterface;

readonly class GetCollectionByUuidQuery implements QueryInterface
{
    public function __construct(
        private string $uuid,
    ) {}

    public function getUuid(): string
    {
        return $this->uuid;
    }
}
