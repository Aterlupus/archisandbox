<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject\String;

use Src\Shared\Domain\ValueObject\SerializableInterface;

interface StringValueObjectInterface extends SerializableInterface
{
    public function getValue(): ?string;
}
