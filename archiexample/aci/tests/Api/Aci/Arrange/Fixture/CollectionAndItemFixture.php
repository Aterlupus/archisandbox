<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci\Arrange\Fixture;

use App\Tests\Api\Aci\Arrange\Fixture\Context\CollectionAndItemContext;
use App\Tests\Api\Aci\Arrange\Mother\CollectionMother;
use App\Tests\Api\Aci\Arrange\Mother\ItemMother;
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

    public function getContext(): CollectionAndItemContext
    {
        $context = parent::getContext();
        assert($context instanceof CollectionAndItemContext);

        return $context;
    }
}
