<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci\Test\Http;

use App\Tests\Api\Aci\AciTestCase;
use App\Tests\Api\Aci\Arrange\Fixture\CollectionAndItemFixture;
use App\Tests\Api\Aci\Arrange\Fixture\CollectionWithItemFixture;
use App\Tests\Api\Aci\Arrange\Mother\CollectionMother;
use App\Tests\Api\Aci\Arrange\Mother\ItemMother;
use App\Tests\Api\Aci\Arrange\RequestFactory\AddItemToCollectionRequestFactory;
use App\Tests\Api\Aci\Assert\CollectionStoreAssert;
use App\Tests\Api\Framework\Assert\ResponseAssert;
use Ramsey\Uuid\Uuid;
use Symfony\Component\HttpFoundation\Response;

final class AddItemToCollectionTest extends AciTestCase
{
    public function testItAddsItemToCollection(): void
    {
        $context = (new CollectionAndItemFixture())->build()->getContext();
        $payload = AddItemToCollectionRequestFactory::valid(
            $context->collection->getVersion()->getValue(),
            $context->item->getUuid()->getValue(),
        );

        $response = $this->aciClient()->addItemToCollection($context->collection->getUuid()->getValue(), $payload);

        $this->assertResponse($response)
            ->hasStatus(Response::HTTP_OK)
            ->hasJsonContentType();

        $body = $response->getJsonBody();
        self::assertIsArray($body);
        self::assertSame([$context->item->getUuid()->getValue()], $body['itemUuids']);
        self::assertSame(2, $body['version']);

        (new CollectionStoreAssert($this->getEntityProbe()))->assertStored(
            $context->collection->getUuid()->getValue(),
            $context->collection->getName()->getValue(),
            $context->collection->getDescription()->getValue(),
            [$context->item->getUuid()->getValue()],
            2,
        );
    }

    public function testItReturnsNotFoundWhenCollectionDoesNotExist(): void
    {
        $item = ItemMother::create();
        $uuid = Uuid::uuid4()->toString();
        $payload = AddItemToCollectionRequestFactory::valid(1, $item->getUuid()->getValue());

        $response = $this->aciClient()->addItemToCollection($uuid, $payload);

        ResponseAssert::assertError($response, Response::HTTP_NOT_FOUND, 'Entity not found.');
    }

    public function testItReturnsNotFoundWhenItemDoesNotExist(): void
    {
        $collection = CollectionMother::create();
        $itemUuid = Uuid::uuid4()->toString();
        $payload = AddItemToCollectionRequestFactory::valid(
            $collection->getVersion()->getValue(),
            $itemUuid,
        );

        $response = $this->aciClient()->addItemToCollection($collection->getUuid()->getValue(), $payload);

        ResponseAssert::assertError($response, Response::HTTP_NOT_FOUND, 'Entity not found.');
    }

    public function testItReturnsValidationErrorWhenItemAlreadyInCollection(): void
    {
        $context = (new CollectionWithItemFixture())->build()->getContext();
        $payload = AddItemToCollectionRequestFactory::valid(
            $context->collection->getVersion()->getValue(),
            $context->item->getUuid()->getValue(),
        );

        $response = $this->aciClient()->addItemToCollection($context->collection->getUuid()->getValue(), $payload);

        ResponseAssert::assertError(
            $response,
            Response::HTTP_UNPROCESSABLE_ENTITY,
            'Item is already a member of the collection.',
        );
    }

    public function testItReturnsConflictWhenVersionDoesNotMatch(): void
    {
        $context = (new CollectionAndItemFixture())->build()->getContext();
        $payload = AddItemToCollectionRequestFactory::valid(
            $context->collection->getVersion()->getValue() + 1,
            $context->item->getUuid()->getValue(),
        );

        $response = $this->aciClient()->addItemToCollection($context->collection->getUuid()->getValue(), $payload);

        ResponseAssert::assertErrorContains($response, Response::HTTP_CONFLICT, 'Version mismatch');
    }
}
