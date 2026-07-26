<?php

declare(strict_types=1);

namespace App\Tests\Api\Item;

use App\Tests\Api\Item\Act\ItemApiClient;
use App\Tests\Api\Shared\SharedTestCase;

abstract class ItemTestCase extends SharedTestCase
{
    protected function itemClient(): ItemApiClient
    {
        return $this->getApiClient(ItemApiClient::class);
    }
}
