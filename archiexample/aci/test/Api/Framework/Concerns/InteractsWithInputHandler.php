<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Concerns;

use App\Tests\Api\Car\Assert\InputStoreAssert;
use App\Tests\Api\Framework\Act\InputHandlerAct;

trait InteractsWithInputHandler
{
    private ?InputHandlerAct $inputHandlerAct = null;

    protected function inputHandlerAct(): InputHandlerAct
    {
        return $this->inputHandlerAct ??= new InputHandlerAct();
    }

    protected function assertInputStore(): InputStoreAssert
    {
        return new InputStoreAssert($this->getEntityProbe());
    }
}
