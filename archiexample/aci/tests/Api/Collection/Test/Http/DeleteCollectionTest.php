<?php

declare(strict_types=1);

namespace App\Tests\Api\Collection\Test\Http;

use App\Tests\Api\Collection\CollectionTestCase;
use App\Tests\Api\Collection\Arrange\Mother\CollectionMother;
use App\Tests\Api\Shared\Arrange\RequestFactory\DeleteVersionedEntityRequestFactory;
use App\Tests\Api\Collection\Assert\CollectionStoreAssert;
use App\Tests\Api\Framework\Assert\ResponseAssert;
use Ramsey\Uuid\Uuid;
use Symfony\Component\HttpFoundation\Response;

final class DeleteCollectionTest extends CollectionTestCase
{
    public function testItDeletesCollection(): void
    {
        $collection = CollectionMother::create();
        $payload = DeleteVersionedEntityRequestFactory::valid($collection->getVersion()->getValue());

        $response = $this->collectionClient()->deleteCollection($collection->getUuid()->getValue(), $payload);

        $this->assertResponse($response)
            ->hasStatus(Response::HTTP_OK)
            ->hasJsonContentType();

        $body = $response->getJsonBody();
        self::assertIsArray($body);
        self::assertSame($collection->getUuid()->getValue(), $body['uuid']);

        (new CollectionStoreAssert($this->getEntityProbe()))->assertDeleted($collection->getUuid()->getValue());
    }

    public function testItReturnsNotFoundWhenCollectionDoesNotExist(): void
    {
        $uuid = Uuid::uuid4()->toString();
        $payload = DeleteVersionedEntityRequestFactory::valid(1);

        $response = $this->collectionClient()->deleteCollection($uuid, $payload);

        ResponseAssert::assertError($response, Response::HTTP_NOT_FOUND, 'Entity not found.');
    }

    public function testItReturnsConflictWhenVersionDoesNotMatch(): void
    {
        $collection = CollectionMother::create();
        $payload = DeleteVersionedEntityRequestFactory::valid($collection->getVersion()->getValue() + 1);

        $response = $this->collectionClient()->deleteCollection($collection->getUuid()->getValue(), $payload);

        ResponseAssert::assertErrorContains($response, Response::HTTP_CONFLICT, 'Version mismatch');
    }
}
