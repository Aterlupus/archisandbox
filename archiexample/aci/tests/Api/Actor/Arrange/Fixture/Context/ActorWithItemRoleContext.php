<?php

declare(strict_types=1);

namespace App\Tests\Api\Actor\Arrange\Fixture\Context;

use App\Tests\Api\Framework\Arrange\Fixture\ContextInterface;
use Src\Actor\Domain\Aggregate\Actor;
use Src\Actor\Domain\Aggregate\ActorItemRole\ActorItemRole;
use Src\Item\Domain\Aggregate\Item;

final readonly class ActorWithItemRoleContext implements ContextInterface
{
    public function __construct(
        public Actor $actor,
        public Item $item,
        public ActorItemRole $actorItemRole,
    ) {
    }
}
