<?php

declare(strict_types=1);

namespace App\Tests\Api\Item\Test\Http;

use App\Tests\Api\Item\ItemTestCase;
use App\Tests\Api\Item\Arrange\Mother\ItemMother;
use App\Tests\Api\Item\Arrange\RequestFactory\AmendItemStatusRequestFactory;
use App\Tests\Api\Item\Assert\ItemStoreAssert;
use App\Tests\Api\Framework\Assert\ResponseAssert;
use Ramsey\Uuid\Uuid;
use Symfony\Component\HttpFoundation\Response;

final class AmendItemStatusTest extends ItemTestCase
{
    public function testItAmendsItemStatus(): void
    {
        $item = ItemMother::create();
        $payload = AmendItemStatusRequestFactory::valid($item->getVersion()->getValue());

        $response = $this->itemClient()->amendItemStatus($item->getUuid()->getValue(), $payload);

        $this->assertResponse($response)
            ->hasStatus(Response::HTTP_OK)
            ->hasJsonContentType();

        $body = $response->getJsonBody();
        self::assertIsArray($body);
        self::assertSame($payload['status'], $body['status']);
        self::assertSame(2, $body['version']);

        (new ItemStoreAssert($this->getEntityProbe()))->assertStored(
            $item->getUuid()->getValue(),
            $item->getName()->getValue(),
            $item->getDescription()->getValue(),
            $payload['status'],
            $item->getType()->getValue(),
            2,
        );
    }

    public function testItReturnsNotFoundWhenItemDoesNotExist(): void
    {
        $uuid = Uuid::uuid4()->toString();
        $payload = AmendItemStatusRequestFactory::valid(1);

        $response = $this->itemClient()->amendItemStatus($uuid, $payload);

        ResponseAssert::assertError($response, Response::HTTP_NOT_FOUND, 'Entity not found.');
    }

    public function testItReturnsConflictWhenVersionDoesNotMatch(): void
    {
        $item = ItemMother::create();
        $payload = AmendItemStatusRequestFactory::valid($item->getVersion()->getValue() + 1);

        $response = $this->itemClient()->amendItemStatus($item->getUuid()->getValue(), $payload);

        ResponseAssert::assertErrorContains($response, Response::HTTP_CONFLICT, 'Version mismatch');
    }

    public function testItReturnsValidationErrorWhenStatusIsInvalid(): void
    {
        $item = ItemMother::create();
        $payload = AmendItemStatusRequestFactory::valid($item->getVersion()->getValue(), 'invalid-status');

        $response = $this->itemClient()->amendItemStatus($item->getUuid()->getValue(), $payload);

        ResponseAssert::assertErrorContains($response, Response::HTTP_UNPROCESSABLE_ENTITY, 'is not available');
    }
}
