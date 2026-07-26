<?php

declare(strict_types=1);

namespace App\Tests\Api\Collection\Test\Http;

use App\Tests\Api\Collection\CollectionTestCase;
use App\Tests\Api\Collection\Arrange\Fixture\CollectionAndItemFixture;
use App\Tests\Api\Collection\Arrange\Fixture\CollectionWithItemFixture;
use App\Tests\Api\Item\Arrange\Mother\ItemMother;
use App\Tests\Api\Shared\Arrange\RequestFactory\DeleteVersionedEntityRequestFactory;
use App\Tests\Api\Collection\Assert\CollectionStoreAssert;
use App\Tests\Api\Framework\Assert\ResponseAssert;
use Ramsey\Uuid\Uuid;
use Symfony\Component\HttpFoundation\Response;

final class RemoveItemFromCollectionTest extends CollectionTestCase
{
    public function testItRemovesItemFromCollection(): void
    {
        $context = (new CollectionWithItemFixture())->build()->getContext();
        $payload = DeleteVersionedEntityRequestFactory::valid($context->collection->getVersion()->getValue());

        $response = $this->collectionClient()->removeItemFromCollection(
            $context->collection->getUuid()->getValue(),
            $context->item->getUuid()->getValue(),
            $payload,
        );

        $this->assertResponse($response)
            ->hasStatus(Response::HTTP_OK)
            ->hasJsonContentType();

        $body = $response->getJsonBody();
        self::assertIsArray($body);
        self::assertSame([], $body['itemUuids']);
        self::assertSame($context->collection->getVersion()->getValue() + 1, $body['version']);

        (new CollectionStoreAssert($this->getEntityProbe()))->assertStored(
            $context->collection->getUuid()->getValue(),
            $context->collection->getName()->getValue(),
            $context->collection->getDescription()->getValue(),
            [],
            $context->collection->getVersion()->getValue() + 1,
        );
    }

    public function testItReturnsNotFoundWhenCollectionDoesNotExist(): void
    {
        $item = ItemMother::create();
        $uuid = Uuid::uuid4()->toString();
        $payload = DeleteVersionedEntityRequestFactory::valid(1);

        $response = $this->collectionClient()->removeItemFromCollection($uuid, $item->getUuid()->getValue(), $payload);

        ResponseAssert::assertError($response, Response::HTTP_NOT_FOUND, 'Entity not found.');
    }

    public function testItReturnsValidationErrorWhenItemIsNotInCollection(): void
    {
        $context = (new CollectionAndItemFixture())->build()->getContext();
        $payload = DeleteVersionedEntityRequestFactory::valid($context->collection->getVersion()->getValue());

        $response = $this->collectionClient()->removeItemFromCollection(
            $context->collection->getUuid()->getValue(),
            $context->item->getUuid()->getValue(),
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
        $context = (new CollectionWithItemFixture())->build()->getContext();
        $payload = DeleteVersionedEntityRequestFactory::valid($context->collection->getVersion()->getValue() + 1);

        $response = $this->collectionClient()->removeItemFromCollection(
            $context->collection->getUuid()->getValue(),
            $context->item->getUuid()->getValue(),
            $payload,
        );

        ResponseAssert::assertErrorContains($response, Response::HTTP_CONFLICT, 'Version mismatch');
    }
}
