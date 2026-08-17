<?php
declare(strict_types=1);

namespace Src\Shared\Application\CQRS\Search;

abstract readonly class AbstractPhraseSearchQuery extends AbstractSortableSearchQuery
{
    public function __construct(
        private ?array $phrase = null,
        ?int $page = null,
        ?int $pageSize = null,
        ?array $sort = null,
    ) {
        parent::__construct($page, $pageSize, $sort);
    }

    public function getPhrase(): ?array
    {
        return $this->phrase;
    }
}
