<?php
declare(strict_types=1);

namespace Src\Shared\Application\Bus;

use Src\Shared\Application\CQRS\CommandInterface;

interface CommandBusInterface
{
    public function dispatch(CommandInterface $command): mixed;
}
