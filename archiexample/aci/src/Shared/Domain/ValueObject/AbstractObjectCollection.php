<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject;

use Iterator;
use JsonSerializable;
use Src\Core\Set;
use Src\Shared\Domain\ValueObject\Exception\InvalidObjectException;

abstract class AbstractObjectCollection implements JsonSerializable, SerializableInterface, Iterator
{
    abstract protected static function getElementClass(): string;

    abstract protected static function createElementFromPrimitives(mixed $value): object;

    public function __construct(
        private array $values
    ) {
        self::assertValuesAreOfType($values);
    }

    public static function create(array $values): static
    {
        return new static($values);
    }

    public static function createFromPrimitives(array $values): static
    {
        return new static(self::createElementsFromPrimitives($values));
    }

    private static function createElementsFromPrimitives(array $values): array
    {
        return array_map(
            fn(mixed $value) => static::createElementFromPrimitives($value),
            $values
        );
    }

    public static function createEmpty(): static
    {
        return new static([]);
    }

    public function find(callable $condition): ?object
    {
        return Set::getFirstWhich(
            $this->getValue(),
            $condition
        );
    }

    public function getFiltered(callable $filterCallback): array
    {
        return array_values(
            array_filter(
                $this->getValue(),
                $filterCallback
            )
        );
    }

    public function contains(callable $condition): bool
    {
        return null !== $this->find($condition);
    }

    public function getFirst(): ?object
    {
        return Set::getFirst($this->getValue());
    }

    public function getLast(): ?object
    {
        return Set::getLast($this->getValue(), true);
    }

    public function getCount(): int
    {
        return count($this->getValue());
    }

    public function isEmpty(): bool
    {
        return 0 === $this->getCount();
    }

    public function add(object $value): void
    {
        self::assertValueIsOfType($value);
        $this->values[] = $value;
    }

    public function delete(callable $condition): void
    {
        foreach ($this->getValue() as $key => $value) {
            if ($condition($value)) {
                unset($this->values[$key]);
                $this->values = array_values($this->values);
                return;
            }
        }
    }

    private static function assertValuesAreOfType(array $values): void
    {
        foreach ($values as $value) {
            self::assertValueIsOfType($value);
        }
    }

    private static function assertValueIsOfType(mixed $value): void
    {
        if (false === is_a($value, static::getElementClass())) {
            throw new InvalidObjectException($value,static::class, static::getElementClass());
        }
    }

    public function getValue(): array
    {
        return $this->values;
    }

    public function getSerializableValue(): array
    {
        return $this->jsonSerialize();
    }

    public function jsonSerialize(): array
    {
        return array_map(
            fn(object $element) => $element->jsonSerialize(),
            $this->getValue()
        );
    }

    /*
     * Iterator
     */

    private int $position = 0;

    public function current(): mixed
    {
        return $this->getValue()[$this->position];
    }

    public function next(): void
    {
        $this->position++;
    }

    public function key(): int
    {
        return $this->position;
    }

    public function valid(): bool
    {
        return isset($this->getValue()[$this->position]);
    }

    public function rewind(): void
    {
        $this->position = 0;
    }
}
