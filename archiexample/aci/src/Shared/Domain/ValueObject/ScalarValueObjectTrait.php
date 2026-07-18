<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject;

trait ScalarValueObjectTrait
{
    use ValueObjectTrait;

    public function equals(self $valueObject): bool
    {
        return
            get_class($this) === get_class($valueObject) &&
            $this->getSerializableValue() === $valueObject->getSerializableValue();
    }
}
