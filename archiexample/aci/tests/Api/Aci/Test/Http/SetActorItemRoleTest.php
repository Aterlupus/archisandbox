<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci\Test\Http;

use App\Tests\Api\Aci\AciTestCase;
use App\Tests\Api\Aci\Arrange\Mother\ActorMother;
use App\Tests\Api\Aci\Arrange\Mother\ItemMother;
use App\Tests\Api\Aci\Arrange\RequestFactory\SetActorItemRoleRequestFactory;
use App\Tests\Api\Aci\Assert\ActorItemRoleStoreAssert;
use App\Tests\Api\Aci\Assert\ActorStoreAssert;
use App\Tests\Api\Framework\Assert\ResponseAssert;
use Ramsey\Uuid\Uuid;
use Symfony\Component\HttpFoundation\Response;

final class SetActorItemRoleTest extends AciTestCase
{
    public function testItSetsActorItemRole(): void
    {
        $actor = ActorMother::create();
        $item = ItemMother::create();
        $payload = SetActorItemRoleRequestFactory::valid($actor->getVersion()->getValue());

        $response = $this->aciClient()->setActorItemRole(
            $actor->getUuid()->getValue(),
            $item->getUuid()->getValue(),
            $payload,
        );

        $this->assertResponse($response)
            ->hasStatus(Response::HTTP_OK)
            ->hasJsonContentType();

        $body = $response->getJsonBody();
        self::assertIsArray($body);
        self::assertSame($actor->getUuid()->getValue(), $body['actorUuid']);
        self::assertSame($item->getUuid()->getValue(), $body['itemUuid']);
        self::assertSame($payload['role'], $body['role']);

        (new ActorItemRoleStoreAssert($this->getEntityProbe()))->assertStored(
            $actor->getUuid()->getValue(),
            $item->getUuid()->getValue(),
            $payload['role'],
        );
        (new ActorStoreAssert($this->getEntityProbe()))->assertStored(
            $actor->getUuid()->getValue(),
            $actor->getName()->getValue(),
            $actor->getDescription()->getValue(),
            $actor->getType()->getValue(),
            $actor->getRoles()->getValue(),
            2,
        );
    }

    public function testItReturnsNotFoundWhenActorDoesNotExist(): void
    {
        $item = ItemMother::create();
        $uuid = Uuid::uuid4()->toString();
        $payload = SetActorItemRoleRequestFactory::valid(1);

        $response = $this->aciClient()->setActorItemRole($uuid, $item->getUuid()->getValue(), $payload);

        ResponseAssert::assertError($response, Response::HTTP_NOT_FOUND, 'Entity not found.');
    }

    public function testItReturnsNotFoundWhenItemDoesNotExist(): void
    {
        $actor = ActorMother::create();
        $itemUuid = Uuid::uuid4()->toString();
        $payload = SetActorItemRoleRequestFactory::valid($actor->getVersion()->getValue());

        $response = $this->aciClient()->setActorItemRole($actor->getUuid()->getValue(), $itemUuid, $payload);

        ResponseAssert::assertError($response, Response::HTTP_NOT_FOUND, 'Entity not found.');
    }

    public function testItReturnsValidationErrorWhenRoleIsInvalid(): void
    {
        $actor = ActorMother::create();
        $item = ItemMother::create();
        $payload = [
            'version' => $actor->getVersion()->getValue(),
            'role' => 'invalid-role',
        ];

        $response = $this->aciClient()->setActorItemRole(
            $actor->getUuid()->getValue(),
            $item->getUuid()->getValue(),
            $payload,
        );

        ResponseAssert::assertErrorContains($response, Response::HTTP_UNPROCESSABLE_ENTITY, 'is not available');
    }

    public function testItReturnsConflictWhenVersionDoesNotMatch(): void
    {
        $actor = ActorMother::create();
        $item = ItemMother::create();
        $payload = SetActorItemRoleRequestFactory::valid($actor->getVersion()->getValue() + 1);

        $response = $this->aciClient()->setActorItemRole(
            $actor->getUuid()->getValue(),
            $item->getUuid()->getValue(),
            $payload,
        );

        ResponseAssert::assertErrorContains($response, Response::HTTP_CONFLICT, 'Version mismatch');
    }
}
