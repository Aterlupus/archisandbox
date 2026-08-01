<?php
declare(strict_types=1);

namespace Src\Actor\Application\GetActorByUuid;

use Src\Shared\Application\CQRS\QueryInterface;

readonly class GetActorByUuidQuery implements QueryInterface
{
    public function __construct(
        private string $uuid,
    ) {}

    public function getUuid(): string
    {
        return $this->uuid;
    }
}
