<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Concerns;

use App\Tests\Api\Framework\Act\ApiResult;
use App\Tests\Api\Framework\Assert\ResponseAssertion;

trait InteractsWithResponseAssertions
{
    protected function assertResponse(ApiResult $result): ResponseAssertion
    {
        return new ResponseAssertion($result);
    }
}
