<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci\Test\Http;

use App\Tests\Api\Aci\AciTestCase;
use App\Tests\Api\Aci\Arrange\RequestFactory\CreateItemRequestFactory;
use App\Tests\Api\Aci\Assert\ItemStoreAssert;
use App\Tests\Api\Framework\Assert\ResponseAssert;
use Src\Item\Domain\Data\ItemStatusMap;
use Src\Item\Domain\Data\ItemTypeMap;
use Symfony\Component\HttpFoundation\Response;

final class CreateItemTest extends AciTestCase
{
    public function testItCreatesItem(): void
    {
        $payload = CreateItemRequestFactory::valid();

        $response = $this->aciClient()->createItem($payload);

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

        $response = $this->aciClient()->createItem($payload);

        ResponseAssert::assertError($response, Response::HTTP_UNPROCESSABLE_ENTITY, 'Name cannot be empty.');
        (new ItemStoreAssert($this->getEntityProbe()))->assertCount(0);
    }

    public function testItReturnsValidationErrorWhenStatusIsInvalid(): void
    {
        $payload = CreateItemRequestFactory::valid(status: 'invalid-status');

        $response = $this->aciClient()->createItem($payload);

        ResponseAssert::assertErrorContains($response, Response::HTTP_UNPROCESSABLE_ENTITY, 'is not available');
        (new ItemStoreAssert($this->getEntityProbe()))->assertCount(0);
    }

    public function testItReturnsValidationErrorWhenTypeIsInvalid(): void
    {
        $payload = CreateItemRequestFactory::valid(type: 'invalid-type');

        $response = $this->aciClient()->createItem($payload);

        ResponseAssert::assertErrorContains($response, Response::HTTP_UNPROCESSABLE_ENTITY, 'is not available');
        (new ItemStoreAssert($this->getEntityProbe()))->assertCount(0);
    }

    public function testItReturnsValidationErrorWhenRequiredFieldIsMissing(): void
    {
        $response = $this->aciClient()->createItem([
            'name' => 'Missing fields item',
            'description' => 'Description only',
            'status' => ItemStatusMap::PLANNED,
        ]);

        ResponseAssert::assertErrorContains(
            $response,
            Response::HTTP_UNPROCESSABLE_ENTITY,
            'Missing required field "type".',
        );
        (new ItemStoreAssert($this->getEntityProbe()))->assertCount(0);
    }
}
