<?php

declare(strict_types=1);

namespace App\Tests\Api\Collection;

use App\Tests\Api\Collection\Act\CollectionApiClient;
use App\Tests\Api\Shared\SharedTestCase;

abstract class CollectionTestCase extends SharedTestCase
{
    protected function collectionClient(): CollectionApiClient
    {
        return $this->getApiClient(CollectionApiClient::class);
    }
}
