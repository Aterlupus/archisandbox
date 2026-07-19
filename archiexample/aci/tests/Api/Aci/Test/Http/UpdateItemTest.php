<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci\Test\Http;

use App\Tests\Api\Aci\AciTestCase;
use App\Tests\Api\Aci\Arrange\Mother\ItemMother;
use App\Tests\Api\Aci\Arrange\RequestFactory\UpdateItemRequestFactory;
use App\Tests\Api\Aci\Assert\ItemStoreAssert;
use App\Tests\Api\Framework\Assert\ResponseAssert;
use Ramsey\Uuid\Uuid;
use Symfony\Component\HttpFoundation\Response;

final class UpdateItemTest extends AciTestCase
{
    public function testItUpdatesItem(): void
    {
        $item = ItemMother::create();
        $payload = UpdateItemRequestFactory::valid($item->getVersion()->getValue());

        $response = $this->aciClient()->updateItem($item->getUuid()->getValue(), $payload);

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

        $response = $this->aciClient()->updateItem($uuid, $payload);

        ResponseAssert::assertError($response, Response::HTTP_NOT_FOUND, 'Entity not found.');
    }

    public function testItReturnsConflictWhenVersionDoesNotMatch(): void
    {
        $item = ItemMother::create();
        $payload = UpdateItemRequestFactory::valid($item->getVersion()->getValue() + 1);

        $response = $this->aciClient()->updateItem($item->getUuid()->getValue(), $payload);

        ResponseAssert::assertErrorContains($response, Response::HTTP_CONFLICT, 'Version mismatch');
    }
}
