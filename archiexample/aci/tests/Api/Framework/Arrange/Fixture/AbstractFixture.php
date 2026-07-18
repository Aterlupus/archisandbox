<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Arrange\Fixture;

use LogicException;

/**
 * Base fixture with shared context storage and getContext() guard.
 */
abstract class AbstractFixture implements FixtureInterface
{
    protected ?ContextInterface $context = null;

    public function getContext(): ContextInterface
    {
        if ($this->context === null) {
            throw new LogicException(sprintf('%s::build() must be called before getContext().', static::class));
        }

        return $this->context;
    }
}
