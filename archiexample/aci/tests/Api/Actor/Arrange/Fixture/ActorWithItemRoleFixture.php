<?php

declare(strict_types=1);

namespace App\Tests\Api\Actor\Arrange\Fixture;

use App\Tests\Api\Actor\Arrange\Fixture\Context\ActorWithItemRoleContext;
use App\Tests\Api\Actor\Arrange\Mother\ActorItemRoleMother;
use App\Tests\Api\Actor\Arrange\Mother\ActorMother;
use App\Tests\Api\Item\Arrange\Mother\ItemMother;
use App\Tests\Api\Framework\Arrange\Fixture\AbstractFixture;

final class ActorWithItemRoleFixture extends AbstractFixture
{
    public function build(): static
    {
        $actor = ActorMother::create();
        $item = ItemMother::create();

        $this->context = new ActorWithItemRoleContext(
            $actor,
            $item,
            ActorItemRoleMother::create($actor, $item),
        );

        return $this;
    }

    #[\Override]
    public function getContext(): ActorWithItemRoleContext
    {
        $context = parent::getContext();
        assert($context instanceof ActorWithItemRoleContext);

        return $context;
    }
}
