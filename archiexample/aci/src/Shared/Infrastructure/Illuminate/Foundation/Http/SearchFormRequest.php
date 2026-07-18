<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Illuminate\Foundation\Http;

class SearchFormRequest extends AbstractFormRequest
{
    public function rules(): array
    {
        return [
            'page' => 'integer',
            'pageSize' => 'integer',
            'sort' => 'array',
        ];
    }

    public function queryParameters(): array
    {
        return [
            'page' => [
                'example' => 1,
            ],
            'pageSize' => [
                'example' => 10,
            ],
            'sort' => [
                'example' => ['uuid' => 'desc'],
            ],
        ];
    }
}
