<?php

declare(strict_types=1);

namespace App\Tests\Api\Collection\Test\Http;

use App\Tests\Api\Collection\CollectionTestCase;
use App\Tests\Api\Collection\Arrange\RequestFactory\CreateCollectionRequestFactory;
use App\Tests\Api\Collection\Assert\CollectionStoreAssert;
use App\Tests\Api\Framework\Assert\ResponseAssert;
use Symfony\Component\HttpFoundation\Response;

final class CreateCollectionTest extends CollectionTestCase
{
    public function testItCreatesCollection(): void
    {
        $payload = CreateCollectionRequestFactory::valid();

        $response = $this->collectionClient()->createCollection($payload);

        $this->assertResponse($response)
            ->hasStatus(Response::HTTP_CREATED)
            ->hasJsonContentType();

        $body = $response->getJsonBody();
        self::assertIsArray($body);
        self::assertArrayHasKey('uuid', $body);
        self::assertSame($payload['name'], $body['name']);
        self::assertSame($payload['description'], $body['description']);
        self::assertSame([], $body['itemUuids']);
        self::assertSame(1, $body['version']);

        (new CollectionStoreAssert($this->getEntityProbe()))->assertStored(
            $body['uuid'],
            $payload['name'],
            $payload['description'],
        );
    }

    public function testItReturnsValidationErrorWhenNameIsEmpty(): void
    {
        $payload = CreateCollectionRequestFactory::valid(name: '');

        $response = $this->collectionClient()->createCollection($payload);

        ResponseAssert::assertError($response, Response::HTTP_UNPROCESSABLE_ENTITY, 'Name cannot be empty.');
        (new CollectionStoreAssert($this->getEntityProbe()))->assertCount(0);
    }

    public function testItReturnsValidationErrorWhenRequiredFieldIsMissing(): void
    {
        $response = $this->collectionClient()->createCollection(CreateCollectionRequestFactory::invalidMissingDescription());

        ResponseAssert::assertErrorContains(
            $response,
            Response::HTTP_UNPROCESSABLE_ENTITY,
            'Missing required field "description".',
        );
        (new CollectionStoreAssert($this->getEntityProbe()))->assertCount(0);
    }
}
