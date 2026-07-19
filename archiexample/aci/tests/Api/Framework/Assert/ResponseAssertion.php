<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework\Assert;

use App\Tests\Api\Framework\Act\ApiResult;

/**
 * Fluent gateway over ResponseAssert static helpers.
 */
final readonly class ResponseAssertion
{
    public function __construct(private ApiResult $result)
    {
    }

    public function hasStatus(int $expectedStatus): self
    {
        ResponseAssert::assertStatus($this->result, $expectedStatus);

        return $this;
    }

    public function isNoContent(): self
    {
        ResponseAssert::assertNoContent($this->result);

        return $this;
    }

    public function hasJsonContentType(): self
    {
        ResponseAssert::assertJsonContentType($this->result);

        return $this;
    }

    public function hasError(int $expectedStatus, ?string $expectedMessage = null): self
    {
        ResponseAssert::assertError($this->result, $expectedStatus, $expectedMessage);

        return $this;
    }

    public function hasErrorContaining(int $expectedStatus, string $expectedSubstring): self
    {
        ResponseAssert::assertErrorContains($this->result, $expectedStatus, $expectedSubstring);

        return $this;
    }
}
