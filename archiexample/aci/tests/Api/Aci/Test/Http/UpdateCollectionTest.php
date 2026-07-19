<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci\Test\Http;

use App\Tests\Api\Aci\AciTestCase;
use App\Tests\Api\Aci\Arrange\Mother\CollectionMother;
use App\Tests\Api\Aci\Arrange\RequestFactory\UpdateCollectionRequestFactory;
use App\Tests\Api\Aci\Assert\CollectionStoreAssert;
use App\Tests\Api\Framework\Assert\ResponseAssert;
use Ramsey\Uuid\Uuid;
use Symfony\Component\HttpFoundation\Response;

final class UpdateCollectionTest extends AciTestCase
{
    public function testItUpdatesCollection(): void
    {
        $collection = CollectionMother::create();
        $payload = UpdateCollectionRequestFactory::valid($collection->getVersion()->getValue());

        $response = $this->aciClient()->updateCollection($collection->getUuid()->getValue(), $payload);

        $this->assertResponse($response)
            ->hasStatus(Response::HTTP_OK)
            ->hasJsonContentType();

        $body = $response->getJsonBody();
        self::assertIsArray($body);
        self::assertSame($payload['name'], $body['name']);
        self::assertSame(2, $body['version']);

        (new CollectionStoreAssert($this->getEntityProbe()))->assertStored(
            $collection->getUuid()->getValue(),
            $payload['name'],
            $payload['description'],
            [],
            2,
        );
    }

    public function testItReturnsNotFoundWhenCollectionDoesNotExist(): void
    {
        $uuid = Uuid::uuid4()->toString();
        $payload = UpdateCollectionRequestFactory::valid(1);

        $response = $this->aciClient()->updateCollection($uuid, $payload);

        ResponseAssert::assertError($response, Response::HTTP_NOT_FOUND, 'Entity not found.');
    }

    public function testItReturnsConflictWhenVersionDoesNotMatch(): void
    {
        $collection = CollectionMother::create();
        $payload = UpdateCollectionRequestFactory::valid($collection->getVersion()->getValue() + 1);

        $response = $this->aciClient()->updateCollection($collection->getUuid()->getValue(), $payload);

        ResponseAssert::assertErrorContains($response, Response::HTTP_CONFLICT, 'Version mismatch');
    }
}
