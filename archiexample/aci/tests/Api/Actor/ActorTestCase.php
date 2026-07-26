<?php

declare(strict_types=1);

namespace App\Tests\Api\Actor;

use App\Tests\Api\Actor\Act\ActorApiClient;
use App\Tests\Api\Shared\SharedTestCase;

abstract class ActorTestCase extends SharedTestCase
{
    protected function actorClient(): ActorApiClient
    {
        return $this->getApiClient(ActorApiClient::class);
    }
}
