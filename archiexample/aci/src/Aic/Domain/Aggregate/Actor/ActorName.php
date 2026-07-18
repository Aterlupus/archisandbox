<?php
declare(strict_types=1);

namespace Src\Aic\Domain\Aggregate\Actor;

use Src\Aic\Domain\Exception\DomainValidationException;
use Src\Shared\Domain\ValueObject\String\AbstractStringValueObject;

readonly class ActorName extends AbstractStringValueObject
{
    public static function create(string $string): static
    {
        if ('' === trim($string)) {
            throw new DomainValidationException('Name cannot be empty.');
        }

        return parent::create($string);
    }
}
