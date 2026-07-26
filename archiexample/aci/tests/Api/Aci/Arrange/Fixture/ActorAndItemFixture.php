<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci\Arrange\Fixture;

use App\Tests\Api\Aci\Arrange\Fixture\Context\ActorAndItemContext;
use App\Tests\Api\Aci\Arrange\Mother\ActorMother;
use App\Tests\Api\Aci\Arrange\Mother\ItemMother;
use App\Tests\Api\Framework\Arrange\Fixture\AbstractFixture;

final class ActorAndItemFixture extends AbstractFixture
{
    public function build(): static
    {
        $this->context = new ActorAndItemContext(
            ActorMother::create(),
            ItemMother::create(),
        );

        return $this;
    }

    public function getContext(): ActorAndItemContext
    {
        $context = parent::getContext();
        assert($context instanceof ActorAndItemContext);

        return $context;
    }
}
