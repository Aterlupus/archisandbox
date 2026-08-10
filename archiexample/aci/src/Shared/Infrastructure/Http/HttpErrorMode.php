<?php

declare(strict_types=1);

namespace Src\Shared\Infrastructure\Http;

enum HttpErrorMode
{
    case ThrowOnHttpError;
    case ReturnResponse;
}
