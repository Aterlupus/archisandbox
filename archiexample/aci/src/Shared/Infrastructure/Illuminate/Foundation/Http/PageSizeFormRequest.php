<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Illuminate\Foundation\Http;

class PageSizeFormRequest extends AbstractFormRequest
{
    public function rules(): array
    {
        return [
            'pageSize' => 'integer',
        ];
    }

    public function queryParameters(): array
    {
        return [
            'pageSize' => [
                'example' => 10,
            ],
        ];
    }
}
