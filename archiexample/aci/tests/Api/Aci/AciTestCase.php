<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci;

use App\Tests\Api\Aci\Act\AciApiClient;
use App\Tests\Api\Framework\ApiTestCase;

abstract class AciTestCase extends ApiTestCase
{
    protected function aciClient(): AciApiClient
    {
        return $this->getApiClient(AciApiClient::class);
    }
}
