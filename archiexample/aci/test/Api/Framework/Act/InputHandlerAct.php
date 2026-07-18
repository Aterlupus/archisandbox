<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Act;

use App\Services\InputHandlerService;

final readonly class InputHandlerAct
{
    public function processPendingInputs(): void
    {
        app(InputHandlerService::class)->handle();
    }
}
