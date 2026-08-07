<?php

declare(strict_types=1);

namespace App\Tests\Api\Actor\Arrange\Fixture;

use App\Tests\Api\Actor\Arrange\Fixture\Context\ActorAndItemContext;
use App\Tests\Api\Actor\Arrange\Mother\ActorMother;
use App\Tests\Api\Item\Arrange\Mother\ItemMother;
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

    #[\Override]
    public function getContext(): ActorAndItemContext
    {
        $context = parent::getContext();
        assert($context instanceof ActorAndItemContext);

        return $context;
    }
}
