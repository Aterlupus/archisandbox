<?php

declare(strict_types=1);

namespace App\Tests\Api\Collection\Arrange\RequestFactory;

use App\Tests\Api\Framework\Arrange\RequestFactory\RequestFactoryInterface;

final class CreateCollectionRequestFactory implements RequestFactoryInterface
{
    /**
     * @return array{name: string, description: string}
     */
    public static function valid(
        string $name = 'New Collection',
        string $description = 'New collection description',
    ): array {
        return [
            'name' => $name,
            'description' => $description,
        ];
    }

    /**
     * @return array{name: string}
     */
    public static function invalidMissingDescription(string $name = 'Only name'): array
    {
        return [
            'name' => $name,
        ];
    }
}
