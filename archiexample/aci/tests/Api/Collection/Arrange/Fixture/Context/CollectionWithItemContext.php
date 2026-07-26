<?php

declare(strict_types=1);

namespace App\Tests\Api\Collection\Arrange\Fixture\Context;

use App\Tests\Api\Framework\Arrange\Fixture\ContextInterface;
use Src\Collection\Domain\Aggregate\Collection;
use Src\Item\Domain\Aggregate\Item;

final readonly class CollectionWithItemContext implements ContextInterface
{
    public function __construct(
        public Collection $collection,
        public Item $item,
    ) {
    }
}
