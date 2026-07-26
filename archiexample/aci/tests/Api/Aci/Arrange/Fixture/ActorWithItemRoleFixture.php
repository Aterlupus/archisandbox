<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci\Arrange\Fixture;

use App\Tests\Api\Aci\Arrange\Fixture\Context\ActorWithItemRoleContext;
use App\Tests\Api\Aci\Arrange\Mother\ActorItemRoleMother;
use App\Tests\Api\Aci\Arrange\Mother\ActorMother;
use App\Tests\Api\Aci\Arrange\Mother\ItemMother;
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

    public function getContext(): ActorWithItemRoleContext
    {
        $context = parent::getContext();
        assert($context instanceof ActorWithItemRoleContext);

        return $context;
    }
}
