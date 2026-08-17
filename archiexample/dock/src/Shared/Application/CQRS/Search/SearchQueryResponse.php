<?php
declare(strict_types=1);

namespace Src\Shared\Application\CQRS\Search;

use JsonSerializable;

readonly class SearchQueryResponse implements JsonSerializable
{
    public function __construct(
        private array $records,
        private int $totalCount
    ) {}

    public function getRecords(): array
    {
        return $this->records;
    }

    public function getTotalCount(): int
    {
        return $this->totalCount;
    }

    public function jsonSerialize(): array
    {
        return [
            'records' => $this->getRecords(),
            'totalCount' => $this->getTotalCount(),
        ];
    }
}
