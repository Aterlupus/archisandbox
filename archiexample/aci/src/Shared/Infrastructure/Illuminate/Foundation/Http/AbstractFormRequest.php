<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Illuminate\Foundation\Http;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

abstract class AbstractFormRequest extends FormRequest
{
    private ?Validator $requestValidator = null;

    private bool $disableValidation = false;

    protected function failedValidation(Validator $validator): void
    {
        $this->requestValidator = $validator;
    }

    public function isValidationFailed(): bool
    {
        return null !== $this->getRequestValidator() && $this->getRequestValidator()->fails();
    }

    public function getRequestValidator(): ?Validator
    {
        return $this->requestValidator;
    }

    protected static function getInValidation(array $values): string
    {
        return 'in:' . implode(',', $values);
    }

    public function getValidatedData(): array
    {
        if ($this->disableValidation) {
            return $this->all();
        } else {
            return $this->validated();
        }
    }

    public function disableValidation(): void
    {
        $this->disableValidation = true;
    }
}
