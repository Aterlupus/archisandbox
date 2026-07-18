<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Arrange\Fixture;

/**
 * Persistence-layer scenario builder.
 *
 * One Fixture class = one scenario. Compose Mothers in build(), expose result via getContext().
 */
interface FixtureInterface
{
    public function build(): static;

    public function getContext(): ContextInterface;
}
