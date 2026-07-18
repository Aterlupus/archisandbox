<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject;

use Src\Core\Set;

trait CollectionValueObjectTrait
{
    use ValueObjectTrait;

    public static function createFromSelfWith(self $valueObject, mixed $newValue): static
    {
        return new static(array_merge(
            $valueObject->getValue(),
            [$newValue]
        ));
    }

    public static function createFromSelfWithout(self $valueObject, mixed $filteredValue): static
    {
        return new static(array_diff(
            $valueObject->getValue(),
            [$filteredValue]
        ));
    }

    public function equals(self $collectionVO): bool
    {
        return
            get_class($this) === get_class($collectionVO) &&
            count($this->getValue()) === count($collectionVO->getValue()) &&
            Set::isEvery(
                $this->getValue(),
                fn($value, $key) => $value === $collectionVO->getValue()[$key]
            );
    }

    public function contains(object $elementVO): bool
    {
        return Set::isAny(
            $this->getValue(),
            fn(mixed $value) => $value === $elementVO->getValue(),
        );
    }

    public function __toString(): string
    {
        return implode(',', $this->getSerializableValue());
    }

    public function count(): int
    {
        return count($this->getValue() ?? []);
    }
}
