<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Act;

use Symfony\Component\Messenger\MessageBusInterface;
use Vehis\Msc\Message\Message;

final readonly class MessageBusAct
{
    public function __construct(private MessageBusInterface $messageBus)
    {
    }

    public function dispatch(Message $message): void
    {
        $this->messageBus->dispatch($message);
    }
}
