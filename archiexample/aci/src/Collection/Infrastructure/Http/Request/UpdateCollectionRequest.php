<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Request;

final readonly class UpdateCollectionRequest
{
    public function __construct(
        public int $version,
        public string $name,
        public string $description,
    ) {}
}
