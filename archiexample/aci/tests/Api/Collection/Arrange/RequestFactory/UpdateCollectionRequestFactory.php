<?php

declare(strict_types=1);

namespace App\Tests\Api\Collection\Arrange\RequestFactory;

use App\Tests\Api\Framework\Arrange\RequestFactory\RequestFactoryInterface;

final class UpdateCollectionRequestFactory implements RequestFactoryInterface
{
    /**
     * @return array{version: int, name: string, description: string}
     */
    public static function valid(
        int $version,
        string $name = 'Updated Collection',
        string $description = 'Updated collection description',
    ): array {
        return [
            'version' => $version,
            'name' => $name,
            'description' => $description,
        ];
    }
}
