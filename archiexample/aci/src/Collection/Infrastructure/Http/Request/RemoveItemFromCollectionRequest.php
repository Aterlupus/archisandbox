<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Request;

final readonly class RemoveItemFromCollectionRequest
{
    public function __construct(
        public int $version,
    ) {}
}
