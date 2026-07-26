<?php

declare(strict_types=1);

namespace App\Tests\Api\Shared\Arrange\RequestFactory;

use App\Tests\Api\Framework\Arrange\RequestFactory\RequestFactoryInterface;

final class DeleteVersionedEntityRequestFactory implements RequestFactoryInterface
{
    /**
     * @return array{version: int}
     */
    public static function valid(int $version): array
    {
        return ['version' => $version];
    }
}
