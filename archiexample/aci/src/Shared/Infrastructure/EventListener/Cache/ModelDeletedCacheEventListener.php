<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\EventListener\Cache;

use Src\Shared\Infrastructure\Event\Repository\ModelDeletedEvent;
use Src\Shared\Infrastructure\Repository\Cache\RepositoryModelCacheFacade;

readonly class ModelDeletedCacheEventListener
{
    public function __construct(
        private RepositoryModelCacheFacade $repositoryCacheFacade,
    ) {}

    public function handle(ModelDeletedEvent $event): void
    {
        $this->repositoryCacheFacade->invalidate(
            $event->getModel(),
        );
    }
}
