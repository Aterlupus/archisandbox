<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Cache\Provider;

use Src\Shared\Infrastructure\Cache\Key\CacheKeyInterface;

interface CacheProviderInterface
{
    public function getData(CacheKeyInterface $cacheKey): mixed;
}
