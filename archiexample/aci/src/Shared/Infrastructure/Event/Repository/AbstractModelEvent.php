<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Event\Repository;

use Src\Shared\Domain\Event\EventInterface;
use Src\Shared\Infrastructure\Illuminate\Database\Eloquent\AbstractModel;

abstract readonly class AbstractModelEvent implements EventInterface
{
    public function __construct(
        private AbstractModel $model,
    ) {}

    public function getModel(): AbstractModel
    {
        return $this->model;
    }
}
