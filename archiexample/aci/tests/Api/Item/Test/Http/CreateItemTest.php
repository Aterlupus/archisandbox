<?php

declare(strict_types=1);

namespace App\Tests\Api\Item\Test\Http;

use App\Tests\Api\Item\ItemTestCase;
use App\Tests\Api\Item\Arrange\RequestFactory\CreateItemRequestFactory;
use App\Tests\Api\Item\Assert\ItemStoreAssert;
use App\Tests\Api\Framework\Assert\ResponseAssert;
use Symfony\Component\HttpFoundation\Response;

final class CreateItemTest extends ItemTestCase
{
    public function testItCreatesItem(): void
    {
        $payload = CreateItemRequestFactory::valid();

        $response = $this->itemClient()->createItem($payload);

        $this->assertResponse($response)
            ->hasStatus(Response::HTTP_CREATED)
            ->hasJsonContentType();

        $body = $response->getJsonBody();
        self::assertIsArray($body);
        self::assertArrayHasKey('uuid', $body);
        self::assertSame($payload['name'], $body['name']);
        self::assertSame($payload['description'], $body['description']);
        self::assertSame($payload['status'], $body['status']);
        self::assertSame($payload['type'], $body['type']);
        self::assertSame(1, $body['version']);
        self::assertArrayHasKey('createdAt', $body);

        (new ItemStoreAssert($this->getEntityProbe()))->assertStored(
            $body['uuid'],
            $payload['name'],
            $payload['description'],
            $payload['status'],
            $payload['type'],
        );
    }

    public function testItReturnsValidationErrorWhenNameIsEmpty(): void
    {
        $payload = CreateItemRequestFactory::valid(name: '');

        $response = $this->itemClient()->createItem($payload);

        ResponseAssert::assertError($response, Response::HTTP_UNPROCESSABLE_ENTITY, 'Name cannot be empty.');
        (new ItemStoreAssert($this->getEntityProbe()))->assertCount(0);
    }

    public function testItReturnsValidationErrorWhenStatusIsInvalid(): void
    {
        $payload = CreateItemRequestFactory::valid(status: 'invalid-status');

        $response = $this->itemClient()->createItem($payload);

        ResponseAssert::assertErrorContains($response, Response::HTTP_UNPROCESSABLE_ENTITY, 'is not available');
        (new ItemStoreAssert($this->getEntityProbe()))->assertCount(0);
    }

    public function testItReturnsValidationErrorWhenTypeIsInvalid(): void
    {
        $payload = CreateItemRequestFactory::valid(type: 'invalid-type');

        $response = $this->itemClient()->createItem($payload);

        ResponseAssert::assertErrorContains($response, Response::HTTP_UNPROCESSABLE_ENTITY, 'is not available');
        (new ItemStoreAssert($this->getEntityProbe()))->assertCount(0);
    }

    public function testItReturnsValidationErrorWhenRequiredFieldIsMissing(): void
    {
        $response = $this->itemClient()->createItem(CreateItemRequestFactory::invalidMissingType());

        ResponseAssert::assertErrorContains(
            $response,
            Response::HTTP_UNPROCESSABLE_ENTITY,
            'Missing required field "type".',
        );
        (new ItemStoreAssert($this->getEntityProbe()))->assertCount(0);
    }
}
