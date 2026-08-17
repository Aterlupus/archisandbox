<?php
declare(strict_types=1);

namespace Src\Shared\Domain\UseCase\Exception;

interface NotFoundExceptionInterface
{
    public function getMessage(): string;
}
