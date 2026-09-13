<?php
declare(strict_types=1);

namespace Src\Item\Infrastructure\Http\Request;

final readonly class DeleteItemRequest
{
    public function __construct(
        public int $version,
    ) {}
}
