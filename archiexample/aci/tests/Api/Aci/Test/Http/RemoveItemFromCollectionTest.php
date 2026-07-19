<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci\Test\Http;

use App\Tests\Api\Aci\AciTestCase;
use App\Tests\Api\Aci\Arrange\Mother\CollectionMother;
use App\Tests\Api\Aci\Arrange\Mother\ItemMother;
use App\Tests\Api\Aci\Arrange\RequestFactory\DeleteVersionedEntityRequestFactory;
use App\Tests\Api\Aci\Assert\CollectionStoreAssert;
use App\Tests\Api\Framework\Assert\ResponseAssert;
use Ramsey\Uuid\Uuid;
use Symfony\Component\HttpFoundation\Response;

final class RemoveItemFromCollectionTest extends AciTestCase
{
    public function testItRemovesItemFromCollection(): void
    {
        $item = ItemMother::create();
        $collection = CollectionMother::create(items: [$item]);
        $payload = DeleteVersionedEntityRequestFactory::valid($collection->getVersion()->getValue());

        $response = $this->aciClient()->removeItemFromCollection(
            $collection->getUuid()->getValue(),
            $item->getUuid()->getValue(),
            $payload,
        );

        $this->assertResponse($response)
            ->hasStatus(Response::HTTP_OK)
            ->hasJsonContentType();

        $body = $response->getJsonBody();
        self::assertIsArray($body);
        self::assertSame([], $body['itemUuids']);
        self::assertSame($collection->getVersion()->getValue() + 1, $body['version']);

        (new CollectionStoreAssert($this->getEntityProbe()))->assertStored(
            $collection->getUuid()->getValue(),
            $collection->getName()->getValue(),
            $collection->getDescription()->getValue(),
            [],
            $collection->getVersion()->getValue() + 1,
        );
    }

    public function testItReturnsNotFoundWhenCollectionDoesNotExist(): void
    {
        $item = ItemMother::create();
        $uuid = Uuid::uuid4()->toString();
        $payload = DeleteVersionedEntityRequestFactory::valid(1);

        $response = $this->aciClient()->removeItemFromCollection($uuid, $item->getUuid()->getValue(), $payload);

        ResponseAssert::assertError($response, Response::HTTP_NOT_FOUND, 'Entity not found.');
    }

    public function testItReturnsValidationErrorWhenItemIsNotInCollection(): void
    {
        $collection = CollectionMother::create();
        $item = ItemMother::create();
        $payload = DeleteVersionedEntityRequestFactory::valid($collection->getVersion()->getValue());

        $response = $this->aciClient()->removeItemFromCollection(
            $collection->getUuid()->getValue(),
            $item->getUuid()->getValue(),
            $payload,
        );

        ResponseAssert::assertError(
            $response,
            Response::HTTP_UNPROCESSABLE_ENTITY,
            'Item is not a member of the collection.',
        );
    }

    public function testItReturnsConflictWhenVersionDoesNotMatch(): void
    {
        $item = ItemMother::create();
        $collection = CollectionMother::create(items: [$item]);
        $payload = DeleteVersionedEntityRequestFactory::valid($collection->getVersion()->getValue() + 1);

        $response = $this->aciClient()->removeItemFromCollection(
            $collection->getUuid()->getValue(),
            $item->getUuid()->getValue(),
            $payload,
        );

        ResponseAssert::assertErrorContains($response, Response::HTTP_CONFLICT, 'Version mismatch');
    }
}
