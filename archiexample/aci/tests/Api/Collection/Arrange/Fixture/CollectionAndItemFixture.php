<?php

declare(strict_types=1);

namespace App\Tests\Api\Collection\Arrange\Fixture;

use App\Tests\Api\Collection\Arrange\Fixture\Context\CollectionAndItemContext;
use App\Tests\Api\Collection\Arrange\Mother\CollectionMother;
use App\Tests\Api\Item\Arrange\Mother\ItemMother;
use App\Tests\Api\Framework\Arrange\Fixture\AbstractFixture;

final class CollectionAndItemFixture extends AbstractFixture
{
    public function build(): static
    {
        $this->context = new CollectionAndItemContext(
            CollectionMother::create(),
            ItemMother::create(),
        );

        return $this;
    }

    #[\Override]
    public function getContext(): CollectionAndItemContext
    {
        $context = parent::getContext();
        assert($context instanceof CollectionAndItemContext);

        return $context;
    }
}
