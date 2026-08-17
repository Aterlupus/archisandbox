<?php
declare(strict_types=1);

namespace Src\Shared\Domain\Aggregate;

use InvalidArgumentException;
use ReflectionClass;
use ReflectionParameter;
use Src\Shared\Domain\ValueObject\SerializableInterface;

trait ConstructorJsonSerializerTrait
{
    protected function jsonSerializeConstructorProperties(): array
    {
        $data = [];
        foreach ($this->getPropertiesNames() as $propertyName) {
            $getter = self::getPropertyGetter($propertyName);

            $value = $this->$getter();
            if ($value instanceof SerializableInterface) {
                $value = $value->getSerializableValue();
            } else if (is_object($value)) {
                throw new InvalidArgumentException(sprintf('object type property "%s" of class "%s" must implement SerializableInterface for Aggregate to be serializable', $propertyName, static::class));
            }

            $data[$propertyName] = $value;
        }

        return $data;
    }

    private function getPropertiesNames(): array
    {
        static $classesProperties = [];

        if (false === isset($this->classesProperties[static::class])) {
            $classesProperties[static::class] = $this->calculatePropertiesNames();
        }

        return $classesProperties[static::class];
    }

    private function calculatePropertiesNames(): array
    {
        $reflectionClass = new ReflectionClass($this);
        $constructor = $reflectionClass->getConstructor();
        $constructorParameters = $constructor?->getParameters() ?? [];

        return array_map(
            fn(ReflectionParameter $constructorParameter) => $constructorParameter->getName(),
            $constructorParameters
        );
    }

    private static function getPropertyGetter(string $propertyName): string
    {
        return sprintf('get%s', ucfirst($propertyName));
    }
}
