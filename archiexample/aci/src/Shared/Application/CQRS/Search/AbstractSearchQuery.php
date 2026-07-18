<?php
declare(strict_types=1);

namespace Src\Shared\Application\CQRS\Search;

use Src\Shared\Application\CQRS\QueryInterface;

abstract readonly class AbstractSearchQuery implements QueryInterface
{
    use SearchValuesParserTrait;

    public function __construct(
        private ?int $page = null,
        private ?int $pageSize = null,
    ) {}

    public static function createFromArray(array $data): self
    {
        return new static(
            self::parseInt($data['page'] ?? null),
            self::parseInt($data['pageSize'] ?? null),
        );
    }

    public function getPage(): ?int
    {
        return $this->page;
    }

    public function getPageSize(): ?int
    {
        return $this->pageSize;
    }
}
