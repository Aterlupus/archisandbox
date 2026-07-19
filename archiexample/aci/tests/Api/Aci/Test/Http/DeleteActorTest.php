<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci\Test\Http;

use App\Tests\Api\Aci\AciTestCase;
use App\Tests\Api\Aci\Arrange\Mother\ActorItemRoleMother;
use App\Tests\Api\Aci\Arrange\Mother\ActorMother;
use App\Tests\Api\Aci\Arrange\Mother\ItemMother;
use App\Tests\Api\Aci\Arrange\RequestFactory\DeleteVersionedEntityRequestFactory;
use App\Tests\Api\Aci\Assert\ActorStoreAssert;
use App\Tests\Api\Framework\Assert\ResponseAssert;
use Ramsey\Uuid\Uuid;
use Symfony\Component\HttpFoundation\Response;

final class DeleteActorTest extends AciTestCase
{
    public function testItDeletesActor(): void
    {
        $actor = ActorMother::create();
        $payload = DeleteVersionedEntityRequestFactory::valid($actor->getVersion()->getValue());

        $response = $this->aciClient()->deleteActor($actor->getUuid()->getValue(), $payload);

        $this->assertResponse($response)
            ->hasStatus(Response::HTTP_OK)
            ->hasJsonContentType();

        $body = $response->getJsonBody();
        self::assertIsArray($body);
        self::assertSame($actor->getUuid()->getValue(), $body['uuid']);

        (new ActorStoreAssert($this->getEntityProbe()))->assertDeleted($actor->getUuid()->getValue());
    }

    public function testItReturnsNotFoundWhenActorDoesNotExist(): void
    {
        $uuid = Uuid::uuid4()->toString();
        $payload = DeleteVersionedEntityRequestFactory::valid(1);

        $response = $this->aciClient()->deleteActor($uuid, $payload);

        ResponseAssert::assertError($response, Response::HTTP_NOT_FOUND, 'Entity not found.');
    }

    public function testItReturnsConflictWhenVersionDoesNotMatch(): void
    {
        $actor = ActorMother::create();
        $payload = DeleteVersionedEntityRequestFactory::valid($actor->getVersion()->getValue() + 1);

        $response = $this->aciClient()->deleteActor($actor->getUuid()->getValue(), $payload);

        ResponseAssert::assertErrorContains($response, Response::HTTP_CONFLICT, 'Version mismatch');
    }

    public function testItReturnsConflictWhenActorHasItemRoleAssignments(): void
    {
        $actor = ActorMother::create();
        $item = ItemMother::create();
        ActorItemRoleMother::create($actor, $item);
        $payload = DeleteVersionedEntityRequestFactory::valid($actor->getVersion()->getValue());

        $response = $this->aciClient()->deleteActor($actor->getUuid()->getValue(), $payload);

        ResponseAssert::assertError(
            $response,
            Response::HTTP_CONFLICT,
            'Actor cannot be deleted because it has item-specific role assignments.',
        );
        (new ActorStoreAssert($this->getEntityProbe()))->assertCount(1);
    }
}
