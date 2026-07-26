<?php

declare(strict_types=1);

namespace App\Tests\Api\Item\Arrange\RequestFactory;

use App\Tests\Api\Framework\Arrange\RequestFactory\RequestFactoryInterface;
use Src\Item\Domain\Data\ItemStatusMap;

final class AmendItemStatusRequestFactory implements RequestFactoryInterface
{
    /**
     * @return array{version: int, status: string}
     */
    public static function valid(int $version, string $status = ItemStatusMap::EXISTING): array
    {
        return [
            'version' => $version,
            'status' => $status,
        ];
    }
}
