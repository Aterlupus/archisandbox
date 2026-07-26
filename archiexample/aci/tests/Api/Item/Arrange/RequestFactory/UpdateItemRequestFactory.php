<?php

declare(strict_types=1);

namespace App\Tests\Api\Item\Arrange\RequestFactory;

use App\Tests\Api\Framework\Arrange\RequestFactory\RequestFactoryInterface;
use Src\Item\Domain\Data\ItemStatusMap;
use Src\Item\Domain\Data\ItemTypeMap;

final class UpdateItemRequestFactory implements RequestFactoryInterface
{
    /**
     * @return array{version: int, name: string, description: string, status: string, type: string}
     */
    public static function valid(
        int $version,
        string $name = 'Updated Item',
        string $description = 'Updated item description',
        string $status = ItemStatusMap::EXISTING,
        string $type = ItemTypeMap::VIRTUAL,
    ): array {
        return [
            'version' => $version,
            'name' => $name,
            'description' => $description,
            'status' => $status,
            'type' => $type,
        ];
    }
}
