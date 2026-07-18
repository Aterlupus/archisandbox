<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Illuminate\Http\Response;

use Symfony\Component\HttpFoundation\Response;

class FoundResponse extends AbstractResponse
{
    protected function getResponseCode(mixed $data = null): int
    {
        return Response::HTTP_FOUND;
    }

    public function __construct(
        string $location,
        ?array $headers = null,
        int $options = 0,
        bool $json = false
    ) {
        $headers ??= [];
        $headers['Location'] = $location;
        parent::__construct(null, $headers, $options, $json);
    }
}
