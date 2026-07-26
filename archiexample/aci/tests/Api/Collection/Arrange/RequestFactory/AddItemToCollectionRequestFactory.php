<?php

declare(strict_types=1);

namespace App\Tests\Api\Collection\Arrange\RequestFactory;

use App\Tests\Api\Framework\Arrange\RequestFactory\RequestFactoryInterface;

final class AddItemToCollectionRequestFactory implements RequestFactoryInterface
{
    /**
     * @return array{version: int, itemUuid: string}
     */
    public static function valid(int $version, string $itemUuid): array
    {
        return [
            'version' => $version,
            'itemUuid' => $itemUuid,
        ];
    }
}
