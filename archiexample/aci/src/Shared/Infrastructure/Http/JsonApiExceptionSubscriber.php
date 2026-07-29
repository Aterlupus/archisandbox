<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Http;

use InvalidArgumentException;
use Src\Shared\Domain\Exception\DomainValidationException;
use Src\Shared\Domain\Exception\ReferentialIntegrityException;
use Src\Shared\Domain\Exception\VersionMismatchException;
use Src\Shared\Domain\UseCase\Exception\EntityNotFoundByUuidException;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\KernelEvents;

final class JsonApiExceptionSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [KernelEvents::EXCEPTION => 'onKernelException'];
    }

    public function onKernelException(ExceptionEvent $event): void
    {
        if (!str_starts_with($event->getRequest()->getPathInfo(), '/api/')) {
            return;
        }

        $exception = $event->getThrowable();

        $response = match (true) {
            $exception instanceof EntityNotFoundByUuidException => new JsonResponse(
                ['error' => 'Entity not found.'],
                404,
            ),
            $exception instanceof VersionMismatchException,
            $exception instanceof ReferentialIntegrityException => new JsonResponse(
                ['error' => $exception->getMessage()],
                409,
            ),
            $exception instanceof DomainValidationException,
            $exception instanceof InvalidArgumentException => new JsonResponse(
                ['error' => $exception->getMessage()],
                422,
            ),
            default => null,
        };

        if ($response !== null) {
            $event->setResponse($response);
        }
    }
}
