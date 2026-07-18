<?php
declare(strict_types=1);

namespace Src\Shared\Domain\ValueObject\String\Collection;

use Countable;
use Iterator;
use Src\Core\StringParser;
use Src\Shared\Domain\ValueObject\CollectionValueObjectTrait;
use Src\Shared\Domain\ValueObject\SerializableInterface;

abstract class AbstractStringCollectionValueObject implements SerializableInterface, Countable, Iterator
{
    use CollectionValueObjectTrait;

    private array $value;

    public function __construct(array $value)
    {
        StringParser::assertAreStrings($value);
        $this->value = array_values($value);
    }

    protected static function getEmptyValue(): array
    {
        return [];
    }

    public static function create(array $value = []): static
    {
        return new static($value);
    }

    public function getValue(): array
    {
        return $this->value;
    }

    public function getSerializableValue(): array
    {
        return $this->getValue();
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
