<?php
declare(strict_types=1);

namespace Src\Aci\Domain\Aggregate\Collection;

use Src\Aci\Domain\Exception\DomainValidationException;
use Src\Shared\Domain\ValueObject\String\AbstractStringValueObject;

readonly class CollectionName extends AbstractStringValueObject
{
    public static function create(string $string): static
    {
        if ('' === trim($string)) {
            throw new DomainValidationException('Name cannot be empty.');
        }

        return parent::create($string);
    }
}
