<?php

declare(strict_types=1);

namespace App\Tests\Api\Item\Arrange\Fixture;

use App\Tests\Api\Collection\Arrange\Mother\CollectionMother;
use App\Tests\Api\Framework\Arrange\Fixture\AbstractFixture;
use App\Tests\Api\Item\Arrange\Fixture\Context\ItemInCollectionContext;
use App\Tests\Api\Item\Arrange\Mother\ItemMother;

final class ItemInCollectionFixture extends AbstractFixture
{
    public function build(): static
    {
        $item = ItemMother::create();

        $this->context = new ItemInCollectionContext(
            $item,
            CollectionMother::create(items: [$item]),
        );

        return $this;
    }

    #[\Override]
    public function getContext(): ItemInCollectionContext
    {
        $context = parent::getContext();
        assert($context instanceof ItemInCollectionContext);

        return $context;
    }
}
