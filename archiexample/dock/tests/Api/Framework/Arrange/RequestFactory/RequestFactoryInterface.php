<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Arrange\RequestFactory;

/**
 * Marker for HTTP request payload builders.
 *
 * Request factories build raw request bodies/params for API calls.
 * They must not persist data or mutate application state.
 */
interface RequestFactoryInterface
{
}
