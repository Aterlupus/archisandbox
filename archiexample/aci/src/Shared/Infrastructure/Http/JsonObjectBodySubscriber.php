<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Http;

use Src\Shared\Domain\Exception\DomainValidationException;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\HttpKernel\Event\ControllerArgumentsEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Rejects JSON scalars/null for API write endpoints before MapRequestPayload runs.
 */
final class JsonObjectBodySubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        // Before RequestPayloadValueResolver (-10100)
        return [KernelEvents::CONTROLLER_ARGUMENTS => ['onControllerArguments', -10050]];
    }

    public function onControllerArguments(ControllerArgumentsEvent $event): void
    {
        $request = $event->getRequest();
        if (!str_starts_with($request->getPathInfo(), '/api/')) {
            return;
        }

        if (!\in_array($request->getMethod(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            return;
        }

        $hasMapRequestPayload = false;
        foreach ($event->getArguments() as $argument) {
            if ($argument instanceof MapRequestPayload) {
                $hasMapRequestPayload = true;
                break;
            }
        }
        if (!$hasMapRequestPayload) {
            return;
        }

        $content = $request->getContent();
        if ('' === $content) {
            return;
        }

        $decoded = json_decode($content, true);
        if (JSON_ERROR_NONE !== json_last_error()) {
            return;
        }

        if (!\is_array($decoded)) {
            throw new DomainValidationException('Request body must be a JSON object.');
        }
    }
}
