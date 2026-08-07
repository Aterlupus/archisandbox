<?php
declare(strict_types=1);

namespace Src\Collection\Domain\Aggregate;

use Src\Shared\Domain\Exception\DomainValidationException;
use Src\Shared\Domain\ValueObject\String\AbstractStringValueObject;

readonly class CollectionName extends AbstractStringValueObject
{
    #[\Override]
    public static function create(string $string): static
    {
        if ('' === trim($string)) {
            throw new DomainValidationException('Name cannot be empty.');
        }

        return parent::create($string);
    }
}
