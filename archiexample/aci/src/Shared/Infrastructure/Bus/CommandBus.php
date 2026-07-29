<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Bus;

use Illuminate\Container\RewindableGenerator;
use Src\Shared\Application\Bus\CommandBusInterface;
use Src\Shared\Application\CQRS\CommandInterface;

class CommandBus extends AbstractBus implements CommandBusInterface
{
    public function __construct(
        private readonly RewindableGenerator $commandHandlersGenerator
    ) {}

    protected function getHandlersGenerator(): RewindableGenerator
    {
        return $this->commandHandlersGenerator;
    }

    public function dispatch(CommandInterface $command): mixed
    {
        return $this->getHandler($command)($command);
    }
}
