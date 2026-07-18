<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Illuminate\Http\Resources\Json;

use Illuminate\Http\Resources\Json\JsonResource;

abstract class AbstractJsonResource extends JsonResource
{
    public static $wrap = null;
}
