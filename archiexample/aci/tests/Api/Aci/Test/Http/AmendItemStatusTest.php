<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci\Test\Http;

use App\Tests\Api\Aci\AciTestCase;
use App\Tests\Api\Aci\Arrange\Mother\ItemMother;
use App\Tests\Api\Aci\Arrange\RequestFactory\AmendItemStatusRequestFactory;
use App\Tests\Api\Aci\Assert\ItemStoreAssert;
use App\Tests\Api\Framework\Assert\ResponseAssert;
use Ramsey\Uuid\Uuid;
use Symfony\Component\HttpFoundation\Response;

final class AmendItemStatusTest extends AciTestCase
{
    public function testItAmendsItemStatus(): void
    {
        $item = ItemMother::create();
        $payload = AmendItemStatusRequestFactory::valid($item->getVersion()->getValue());

        $response = $this->aciClient()->amendItemStatus($item->getUuid()->getValue(), $payload);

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

        $response = $this->aciClient()->amendItemStatus($uuid, $payload);

        ResponseAssert::assertError($response, Response::HTTP_NOT_FOUND, 'Entity not found.');
    }

    public function testItReturnsConflictWhenVersionDoesNotMatch(): void
    {
        $item = ItemMother::create();
        $payload = AmendItemStatusRequestFactory::valid($item->getVersion()->getValue() + 1);

        $response = $this->aciClient()->amendItemStatus($item->getUuid()->getValue(), $payload);

        ResponseAssert::assertErrorContains($response, Response::HTTP_CONFLICT, 'Version mismatch');
    }
}
