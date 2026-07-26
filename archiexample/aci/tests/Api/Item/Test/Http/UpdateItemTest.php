<?php

declare(strict_types=1);

namespace App\Tests\Api\Item\Test\Http;

use App\Tests\Api\Item\ItemTestCase;
use App\Tests\Api\Item\Arrange\Mother\ItemMother;
use App\Tests\Api\Item\Arrange\RequestFactory\UpdateItemRequestFactory;
use App\Tests\Api\Item\Assert\ItemStoreAssert;
use App\Tests\Api\Framework\Assert\ResponseAssert;
use Ramsey\Uuid\Uuid;
use Symfony\Component\HttpFoundation\Response;

final class UpdateItemTest extends ItemTestCase
{
    public function testItUpdatesItem(): void
    {
        $item = ItemMother::create();
        $payload = UpdateItemRequestFactory::valid($item->getVersion()->getValue());

        $response = $this->itemClient()->updateItem($item->getUuid()->getValue(), $payload);

        $this->assertResponse($response)
            ->hasStatus(Response::HTTP_OK)
            ->hasJsonContentType();

        $body = $response->getJsonBody();
        self::assertIsArray($body);
        self::assertSame($item->getUuid()->getValue(), $body['uuid']);
        self::assertSame($payload['name'], $body['name']);
        self::assertSame(2, $body['version']);

        (new ItemStoreAssert($this->getEntityProbe()))->assertStored(
            $item->getUuid()->getValue(),
            $payload['name'],
            $payload['description'],
            $payload['status'],
            $payload['type'],
            2,
        );
    }

    public function testItReturnsNotFoundWhenItemDoesNotExist(): void
    {
        $uuid = Uuid::uuid4()->toString();
        $payload = UpdateItemRequestFactory::valid(1);

        $response = $this->itemClient()->updateItem($uuid, $payload);

        ResponseAssert::assertError($response, Response::HTTP_NOT_FOUND, 'Entity not found.');
    }

    public function testItReturnsConflictWhenVersionDoesNotMatch(): void
    {
        $item = ItemMother::create();
        $payload = UpdateItemRequestFactory::valid($item->getVersion()->getValue() + 1);

        $response = $this->itemClient()->updateItem($item->getUuid()->getValue(), $payload);

        ResponseAssert::assertErrorContains($response, Response::HTTP_CONFLICT, 'Version mismatch');
    }
}
