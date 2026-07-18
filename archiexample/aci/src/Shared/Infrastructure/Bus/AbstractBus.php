<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Bus;

use Illuminate\Container\RewindableGenerator;
use RuntimeException;

abstract class AbstractBus
{
    private array $handlers;

    abstract protected function getHandlersGenerator(): RewindableGenerator;

    protected function registerHandlers(): void
    {
        $this->handlers = [];
        foreach ($this->getHandlersGenerator() as $handler) {
            $messageClass = preg_replace('/Handler$/s', '', get_class($handler));
            $this->handlers[$messageClass] = $handler;
        }
    }

    protected function getHandlers(): array
    {
        if (false === isset($this->handlers)) {
            $this->registerHandlers();
        }

        return $this->handlers;
    }

    protected function getHandler(object $message): callable
    {
        if (isset($this->getHandlers()[get_class($message)])) {
            return $this->getHandlers()[get_class($message)];
        } else {
            throw new RuntimeException(sprintf('Handler for message "%s" not found.', get_class($message)));
        }
    }
}
