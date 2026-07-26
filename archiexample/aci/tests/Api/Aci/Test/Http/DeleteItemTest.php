<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci\Test\Http;

use App\Tests\Api\Aci\AciTestCase;
use App\Tests\Api\Aci\Arrange\Fixture\CollectionWithItemFixture;
use App\Tests\Api\Aci\Arrange\Mother\ItemMother;
use App\Tests\Api\Aci\Arrange\RequestFactory\DeleteVersionedEntityRequestFactory;
use App\Tests\Api\Aci\Assert\ItemStoreAssert;
use App\Tests\Api\Framework\Assert\ResponseAssert;
use Ramsey\Uuid\Uuid;
use Symfony\Component\HttpFoundation\Response;

final class DeleteItemTest extends AciTestCase
{
    public function testItDeletesItem(): void
    {
        $item = ItemMother::create();
        $payload = DeleteVersionedEntityRequestFactory::valid($item->getVersion()->getValue());

        $response = $this->aciClient()->deleteItem($item->getUuid()->getValue(), $payload);

        $this->assertResponse($response)
            ->hasStatus(Response::HTTP_OK)
            ->hasJsonContentType();

        $body = $response->getJsonBody();
        self::assertIsArray($body);
        self::assertSame($item->getUuid()->getValue(), $body['uuid']);

        (new ItemStoreAssert($this->getEntityProbe()))->assertDeleted($item->getUuid()->getValue());
    }

    public function testItReturnsNotFoundWhenItemDoesNotExist(): void
    {
        $uuid = Uuid::uuid4()->toString();
        $payload = DeleteVersionedEntityRequestFactory::valid(1);

        $response = $this->aciClient()->deleteItem($uuid, $payload);

        ResponseAssert::assertError($response, Response::HTTP_NOT_FOUND, 'Entity not found.');
    }

    public function testItReturnsConflictWhenVersionDoesNotMatch(): void
    {
        $item = ItemMother::create();
        $payload = DeleteVersionedEntityRequestFactory::valid($item->getVersion()->getValue() + 1);

        $response = $this->aciClient()->deleteItem($item->getUuid()->getValue(), $payload);

        ResponseAssert::assertErrorContains($response, Response::HTTP_CONFLICT, 'Version mismatch');
    }

    public function testItReturnsConflictWhenItemIsReferencedByCollection(): void
    {
        $context = (new CollectionWithItemFixture())->build()->getContext();
        $payload = DeleteVersionedEntityRequestFactory::valid($context->item->getVersion()->getValue());

        $response = $this->aciClient()->deleteItem($context->item->getUuid()->getValue(), $payload);

        ResponseAssert::assertError(
            $response,
            Response::HTTP_CONFLICT,
            'Item cannot be deleted because it is referenced by a collection.',
        );
        (new ItemStoreAssert($this->getEntityProbe()))->assertCount(1);
    }
}
