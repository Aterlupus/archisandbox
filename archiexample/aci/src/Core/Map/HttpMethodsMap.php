<?php
declare(strict_types=1);

namespace Src\Core\Map;

class HttpMethodsMap extends AbstractConstantsMap
{
    const string GET = 'GET';
    const string POST = 'POST';
    const string PUT = 'PUT';
    const string DELETE = 'DELETE';
    const string PATCH = 'PATCH';
}
