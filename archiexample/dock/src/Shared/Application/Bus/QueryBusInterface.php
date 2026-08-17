<?php
declare(strict_types=1);

namespace Src\Shared\Application\Bus;

use Src\Shared\Application\CQRS\QueryInterface;

interface QueryBusInterface
{
    public function dispatch(QueryInterface $query): mixed;
}
