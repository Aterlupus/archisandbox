<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci\Test\Http;

use App\Tests\Api\Aci\AciTestCase;
use App\Tests\Api\Aci\Arrange\Fixture\ActorAndItemFixture;
use App\Tests\Api\Aci\Arrange\Fixture\ActorWithItemRoleFixture;
use App\Tests\Api\Aci\Arrange\Mother\ItemMother;
use App\Tests\Api\Aci\Arrange\RequestFactory\DeleteVersionedEntityRequestFactory;
use App\Tests\Api\Aci\Assert\ActorItemRoleStoreAssert;
use App\Tests\Api\Framework\Assert\ResponseAssert;
use Ramsey\Uuid\Uuid;
use Symfony\Component\HttpFoundation\Response;

final class RemoveActorItemRoleTest extends AciTestCase
{
    public function testItRemovesActorItemRole(): void
    {
        $context = (new ActorWithItemRoleFixture())->build()->getContext();
        $payload = DeleteVersionedEntityRequestFactory::valid($context->actor->getVersion()->getValue());

        $response = $this->aciClient()->removeActorItemRole(
            $context->actor->getUuid()->getValue(),
            $context->item->getUuid()->getValue(),
            $payload,
        );

        $this->assertResponse($response)
            ->hasStatus(Response::HTTP_OK)
            ->hasJsonContentType();

        $body = $response->getJsonBody();
        self::assertIsArray($body);
        self::assertSame($context->actor->getUuid()->getValue(), $body['actorUuid']);
        self::assertSame($context->item->getUuid()->getValue(), $body['itemUuid']);

        (new ActorItemRoleStoreAssert($this->getEntityProbe()))->assertNotStored(
            $context->actor->getUuid()->getValue(),
            $context->item->getUuid()->getValue(),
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
        $context = (new ActorAndItemFixture())->build()->getContext();
        $payload = DeleteVersionedEntityRequestFactory::valid($context->actor->getVersion()->getValue());

        $response = $this->aciClient()->removeActorItemRole(
            $context->actor->getUuid()->getValue(),
            $context->item->getUuid()->getValue(),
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
        $context = (new ActorWithItemRoleFixture())->build()->getContext();
        $payload = DeleteVersionedEntityRequestFactory::valid($context->actor->getVersion()->getValue() + 1);

        $response = $this->aciClient()->removeActorItemRole(
            $context->actor->getUuid()->getValue(),
            $context->item->getUuid()->getValue(),
            $payload,
        );

        ResponseAssert::assertErrorContains($response, Response::HTTP_CONFLICT, 'Version mismatch');
    }
}
