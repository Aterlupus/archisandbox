<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Illuminate\Http\Response;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;

abstract class AbstractResponse extends JsonResponse
{
    abstract protected function getResponseCode(mixed $data = null): int;

    protected static function getDefaultResponseMessage(): mixed { return null; }

    public function __construct(
        mixed $data = null,
        ?array $headers = null,
        int $options = 0,
        bool $json = false
    ) {
        if (self::isJsonResponse($data)) {
            $this->assignJsonResourceStatusCode($data);
        }

        if (null === $data && null !== static::getDefaultResponseMessage()) {
            $data = static::getDefaultResponseMessage();
        }

        parent::__construct(
            $data,
            $this->getResponseCode($data),
            $headers ?? ['Access-Control-Allow-Origin' => '*'],
            $options,
            $json,
        );
    }

    public static function createFromMessage(string $message): static
    {
        return new static(['errors' => [$message]]);
    }

    public static function createFromException(Exception $exception): self
    {
        return self::createFromMessage($exception->getMessage());
    }

    private static function isJsonResponse(mixed $object): bool
    {
        return is_a($object, JsonResource::class);
    }

    private function assignJsonResourceStatusCode(JsonResource $jsonResponse): void
    {
        $responseCode = $this->getResponseCode($jsonResponse);
        $jsonResponse->response()->setStatusCode($responseCode);
    }

    public function toResponse(): static
    {
        return $this;
    }
}
