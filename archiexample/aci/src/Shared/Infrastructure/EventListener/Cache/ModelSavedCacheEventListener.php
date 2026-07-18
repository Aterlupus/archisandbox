<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\EventListener\Cache;

use Src\Shared\Infrastructure\Event\Repository\ModelSavedEvent;
use Src\Shared\Infrastructure\Repository\Cache\RepositoryModelCacheFacade;

readonly class ModelSavedCacheEventListener
{
    public function __construct(
        private RepositoryModelCacheFacade $repositoryCacheFacade,
    ) {}

    public function handle(ModelSavedEvent $event): void
    {
        $this->repositoryCacheFacade->invalidate(
            $event->getModel(),
        );
    }
}
