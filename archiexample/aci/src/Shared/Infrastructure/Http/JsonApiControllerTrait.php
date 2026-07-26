<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Http;

use InvalidArgumentException;
use Src\Shared\Domain\Exception\DomainValidationException;
use Src\Shared\Domain\Exception\ReferentialIntegrityException;
use Src\Shared\Domain\Exception\VersionMismatchException;
use Src\Shared\Domain\UseCase\Exception\EntityNotFoundByUuidException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

trait JsonApiControllerTrait
{
    private function handle(callable $operation): JsonResponse
    {
        try {
            return $operation();
        } catch (EntityNotFoundByUuidException) {
            return new JsonResponse(['error' => 'Entity not found.'], 404);
        } catch (VersionMismatchException $exception) {
            return new JsonResponse(['error' => $exception->getMessage()], 409);
        } catch (ReferentialIntegrityException $exception) {
            return new JsonResponse(['error' => $exception->getMessage()], 409);
        } catch (DomainValidationException|InvalidArgumentException $exception) {
            return new JsonResponse(['error' => $exception->getMessage()], 422);
        }
    }

    /**
     * @param string[] $requiredFields
     */
    private function body(Request $request, array $requiredFields): array
    {
        $body = json_decode($request->getContent() ?: '{}', true);
        if (!is_array($body)) {
            throw new DomainValidationException('Request body must be a JSON object.');
        }

        foreach ($requiredFields as $field) {
            if (!array_key_exists($field, $body)) {
                throw new DomainValidationException(sprintf('Missing required field "%s".', $field));
            }
        }

        return $body;
    }

    /**
     * @param string[] $fields
     *
     * @return string[]
     */
    private function values(Request $request, array $fields): array
    {
        $body = $this->body($request, $fields);

        return array_map(static fn(string $field): string => (string) $body[$field], $fields);
    }

    /**
     * @return string[]
     */
    private function arrayValue(array $body, string $field): array
    {
        if (!is_array($body[$field])) {
            throw new DomainValidationException(sprintf('Field "%s" must be an array.', $field));
        }

        return $body[$field];
    }
}
