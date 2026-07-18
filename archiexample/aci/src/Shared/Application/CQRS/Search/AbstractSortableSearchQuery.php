<?php
declare(strict_types=1);

namespace Src\Shared\Application\CQRS\Search;

abstract readonly class AbstractSortableSearchQuery extends AbstractSearchQuery
{
    public function __construct(
        ?int $page = null,
        ?int $pageSize = null,
        private ?array $sort = null,
    ) {
        parent::__construct($page, $pageSize);
    }

    public function getSort(): ?array
    {
        return $this->sort;
    }
}
