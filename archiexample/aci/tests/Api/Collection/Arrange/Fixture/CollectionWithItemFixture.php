<?php

declare(strict_types=1);

namespace App\Tests\Api\Collection\Arrange\Fixture;

use App\Tests\Api\Collection\Arrange\Fixture\Context\CollectionWithItemContext;
use App\Tests\Api\Collection\Arrange\Mother\CollectionMother;
use App\Tests\Api\Item\Arrange\Mother\ItemMother;
use App\Tests\Api\Framework\Arrange\Fixture\AbstractFixture;

final class CollectionWithItemFixture extends AbstractFixture
{
    public function build(): static
    {
        $item = ItemMother::create();

        $this->context = new CollectionWithItemContext(
            CollectionMother::create(items: [$item]),
            $item,
        );

        return $this;
    }

    #[\Override]
    public function getContext(): CollectionWithItemContext
    {
        $context = parent::getContext();
        assert($context instanceof CollectionWithItemContext);

        return $context;
    }
}
