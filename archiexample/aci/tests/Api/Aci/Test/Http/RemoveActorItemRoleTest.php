<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci\Test\Http;

use App\Tests\Api\Aci\AciTestCase;
use App\Tests\Api\Aci\Arrange\Mother\ActorItemRoleMother;
use App\Tests\Api\Aci\Arrange\Mother\ActorMother;
use App\Tests\Api\Aci\Arrange\Mother\ItemMother;
use App\Tests\Api\Aci\Arrange\RequestFactory\DeleteVersionedEntityRequestFactory;
use App\Tests\Api\Aci\Assert\ActorItemRoleStoreAssert;
use App\Tests\Api\Aci\Assert\ActorStoreAssert;
use App\Tests\Api\Framework\Assert\ResponseAssert;
use Ramsey\Uuid\Uuid;
use Symfony\Component\HttpFoundation\Response;

final class RemoveActorItemRoleTest extends AciTestCase
{
    public function testItRemovesActorItemRole(): void
    {
        $actor = ActorMother::create();
        $item = ItemMother::create();
        ActorItemRoleMother::create($actor, $item);
        $payload = DeleteVersionedEntityRequestFactory::valid($actor->getVersion()->getValue());

        $response = $this->aciClient()->removeActorItemRole(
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

        (new ActorItemRoleStoreAssert($this->getEntityProbe()))->assertNotStored(
            $actor->getUuid()->getValue(),
            $item->getUuid()->getValue(),
        );
    }

    public function testItReturnsNotFoundWhenActorDoesNotExist(): void
    {
        $item = ItemMother::create();
        $uuid = Uuid::uuid4()->toString();
        $payload = DeleteVersionedEntityRequestFactory::valid(1);

        $response = $this->aciClient()->removeActorItemRole($uuid, $item->getUuid()->getValue(), $payload);

        ResponseAssert::assertError($response, Response::HTTP_NOT_FOUND, 'Entity not found.');
    }

    public function testItReturnsValidationErrorWhenAssignmentDoesNotExist(): void
    {
        $actor = ActorMother::create();
        $item = ItemMother::create();
        $payload = DeleteVersionedEntityRequestFactory::valid($actor->getVersion()->getValue());

        $response = $this->aciClient()->removeActorItemRole(
            $actor->getUuid()->getValue(),
            $item->getUuid()->getValue(),
            $payload,
        );

        ResponseAssert::assertError(
            $response,
            Response::HTTP_UNPROCESSABLE_ENTITY,
            'Actor does not have a role assignment for the specified item.',
        );
    }

    public function testItReturnsConflictWhenVersionDoesNotMatch(): void
    {
        $actor = ActorMother::create();
        $item = ItemMother::create();
        ActorItemRoleMother::create($actor, $item);
        $payload = DeleteVersionedEntityRequestFactory::valid($actor->getVersion()->getValue() + 1);

        $response = $this->aciClient()->removeActorItemRole(
            $actor->getUuid()->getValue(),
            $item->getUuid()->getValue(),
            $payload,
        );

        ResponseAssert::assertErrorContains($response, Response::HTTP_CONFLICT, 'Version mismatch');
    }
}
