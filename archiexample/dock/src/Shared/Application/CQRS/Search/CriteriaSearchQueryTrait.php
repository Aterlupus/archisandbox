<?php
declare(strict_types=1);

namespace Src\Shared\Application\CQRS\Search;

trait CriteriaSearchQueryTrait
{
    abstract protected static function getCriteriaFields(): array;

    public function getCriteria(): array
    {
        $criteria = [];
        foreach (static::getCriteriaFields() as $field) {
            $getter = sprintf('get%s', ucfirst((string) $field));
            if (null !== $this->$getter()) {
                $criteria[$field] = $this->$getter();
            }
        }

        return $criteria;
    }
}
