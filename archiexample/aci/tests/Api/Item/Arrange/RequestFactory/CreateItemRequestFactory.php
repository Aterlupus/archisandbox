<?php

declare(strict_types=1);

namespace App\Tests\Api\Item\Arrange\RequestFactory;

use App\Tests\Api\Framework\Arrange\RequestFactory\RequestFactoryInterface;
use Src\Item\Domain\Data\ItemStatusMap;
use Src\Item\Domain\Data\ItemTypeMap;

final class CreateItemRequestFactory implements RequestFactoryInterface
{
    /**
     * @return array{name: string, description: string, status: string, type: string}
     */
    public static function valid(
        string $name = 'New Item',
        string $description = 'New item description',
        string $status = ItemStatusMap::PLANNED,
        string $type = ItemTypeMap::MATERIAL,
    ): array {
        return [
            'name' => $name,
            'description' => $description,
            'status' => $status,
            'type' => $type,
        ];
    }

    /**
     * @return array{name: string, description: string, status: string}
     */
    public static function invalidMissingType(
        string $name = 'Missing fields item',
        string $description = 'Description only',
        string $status = ItemStatusMap::PLANNED,
    ): array {
        return [
            'name' => $name,
            'description' => $description,
            'status' => $status,
        ];
    }
}
