<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Php81\Rector\Property\ReadOnlyPropertyRector;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/src',
        __DIR__ . '/tests',
    ])
    ->withPhpSets()
    // Raise gradually: start at 0, bump when ready for more aggressive rules
    ->withTypeCoverageLevel(0)
    ->withDeadCodeLevel(0)
    ->withCodeQualityLevel(0)
    // Doctrine assigns IDENTITY $id after insert; readonly breaks assignPostInsertId
    ->withSkip([
        ReadOnlyPropertyRector::class => [
            __DIR__ . '/src/Actor/Domain/Aggregate',
            __DIR__ . '/src/Collection/Domain/Aggregate',
            __DIR__ . '/src/Item/Domain/Aggregate',
        ],
    ]);
