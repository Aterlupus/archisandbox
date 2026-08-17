<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject;

interface SerializableInterface
{
    public function getSerializableValue(): array|string|float|int|bool|null;
}
