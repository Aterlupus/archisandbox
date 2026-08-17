<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject;

trait ScalarValueObjectTrait
{
    use ValueObjectTrait;

    public function equals(self $valueObject): bool
    {
        return
            $this::class === $valueObject::class &&
            $this->getSerializableValue() === $valueObject->getSerializableValue();
    }
}
