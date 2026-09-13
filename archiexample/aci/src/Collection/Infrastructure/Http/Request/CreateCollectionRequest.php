<?php
declare(strict_types=1);

namespace Src\Collection\Infrastructure\Http\Request;

final readonly class CreateCollectionRequest
{
    public function __construct(
        public string $name,
        public string $description,
    ) {}
}
