<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Http;

use Src\Shared\Domain\Exception\DomainValidationException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Serializer\Exception\MissingConstructorArgumentsException;
use Symfony\Component\Serializer\Exception\NotNormalizableValueException;
use Symfony\Component\Serializer\Exception\PartialDenormalizationException;
use Symfony\Component\Validator\Exception\ValidationFailedException;
use Throwable;

/**
 * Maps Symfony MapRequestPayload / serializer failures to ACI DomainValidationException messages.
 */
final class MapRequestPayloadErrorMapper
{
    public static function toDomainValidation(Throwable $throwable, ?Request $request = null): ?DomainValidationException
    {
        $bodyKeys = self::jsonObjectKeys($request);

        for ($current = $throwable; null !== $current; $current = $current->getPrevious()) {
            if ($current instanceof MissingConstructorArgumentsException) {
                $missing = $current->getMissingConstructorArguments();
                if ([] !== $missing) {
                    return new DomainValidationException(sprintf(
                        'Missing required field "%s".',
                        $missing[0],
                    ));
                }
            }

            if ($current instanceof PartialDenormalizationException) {
                foreach ($current->getErrors() as $error) {
                    if (!$error instanceof NotNormalizableValueException) {
                        continue;
                    }
                    $path = $error->getPath();
                    if (null === $path || '' === $path) {
                        continue;
                    }

                    return self::fieldError($path, $error->getExpectedTypes() ?? [], $bodyKeys);
                }
            }

            if ($current instanceof ValidationFailedException) {
                foreach ($current->getViolations() as $violation) {
                    $path = $violation->getPropertyPath();
                    if ('' === $path) {
                        continue;
                    }
                    $typeParam = $violation->getParameters()['{{ type }}'] ?? '';
                    $expected = str_contains((string) $typeParam, 'array') ? ['array'] : [];
                    $message = $violation->getMessage();
                    if (str_contains($message, 'type') && str_contains($message, 'array')) {
                        $expected = ['array'];
                    }

                    return self::fieldError($path, $expected, $bodyKeys);
                }
            }

            if ($current instanceof BadRequestHttpException
                && str_contains($current->getMessage(), 'invalid "json" data')
            ) {
                return new DomainValidationException('Request body must be a JSON object.');
            }
        }

        return null;
    }

    /**
     * @param string[]     $expectedTypes
     * @param string[]|null $bodyKeys
     */
    private static function fieldError(string $path, array $expectedTypes, ?array $bodyKeys): DomainValidationException
    {
        $missingFromBody = null === $bodyKeys || !\array_key_exists($path, $bodyKeys);
        if ($missingFromBody) {
            return new DomainValidationException(sprintf('Missing required field "%s".', $path));
        }

        if (\in_array('array', $expectedTypes, true)) {
            return new DomainValidationException(sprintf('Field "%s" must be an array.', $path));
        }

        return new DomainValidationException(sprintf('Missing required field "%s".', $path));
    }

    /**
     * @return array<string, true>|null
     */
    private static function jsonObjectKeys(?Request $request): ?array
    {
        if (null === $request) {
            return null;
        }

        $decoded = json_decode($request->getContent() ?: '{}', true);
        if (!\is_array($decoded)) {
            return null;
        }

        return array_fill_keys(array_keys($decoded), true);
    }
}
