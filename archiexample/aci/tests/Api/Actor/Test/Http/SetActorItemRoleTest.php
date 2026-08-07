<?php

declare(strict_types=1);

namespace App\Tests\Api\Actor\Test\Http;

use App\Tests\Api\Actor\ActorTestCase;
use App\Tests\Api\Actor\Arrange\Fixture\ActorAndItemFixture;
use App\Tests\Api\Actor\Arrange\Fixture\ActorWithItemRoleFixture;
use App\Tests\Api\Actor\Arrange\Mother\ActorMother;
use App\Tests\Api\Item\Arrange\Mother\ItemMother;
use App\Tests\Api\Actor\Arrange\RequestFactory\SetActorItemRoleRequestFactory;
use App\Tests\Api\Actor\Assert\ActorItemRoleStoreAssert;
use App\Tests\Api\Actor\Assert\ActorStoreAssert;
use App\Tests\Api\Framework\Assert\ResponseAssert;
use Ramsey\Uuid\Uuid;
use Src\Actor\Domain\Data\ActorRoleMap;
use Symfony\Component\HttpFoundation\Response;

final class SetActorItemRoleTest extends ActorTestCase
{
    public function testItSetsActorItemRole(): void
    {
        $context = (new ActorAndItemFixture())->build()->getContext();
        $payload = SetActorItemRoleRequestFactory::valid($context->actor->getVersion()->getValue());

        $response = $this->actorClient()->setActorItemRole(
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
        self::assertSame($payload['role'], $body['role']);

        (new ActorItemRoleStoreAssert($this->getEntityProbe()))->assertStored(
            $context->actor->getUuid()->getValue(),
            $context->item->getUuid()->getValue(),
            $payload['role'],
        );
        (new ActorStoreAssert($this->getEntityProbe()))->assertStored(
            $context->actor->getUuid()->getValue(),
            $context->actor->getName()->getValue(),
            $context->actor->getDescription()->getValue(),
            $context->actor->getType()->getValue(),
            $context->actor->getRoles()->getValue(),
            2,
        );
    }

    public function testItUpdatesExistingActorItemRole(): void
    {
        $context = (new ActorWithItemRoleFixture())->build()->getContext();
        $payload = SetActorItemRoleRequestFactory::valid(
            $context->actor->getVersion()->getValue(),
            ActorRoleMap::OWNER,
        );

        $response = $this->actorClient()->setActorItemRole(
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
        self::assertSame(ActorRoleMap::OWNER, $body['role']);
        self::assertSame(2, $body['version']);

        (new ActorItemRoleStoreAssert($this->getEntityProbe()))->assertStored(
            $context->actor->getUuid()->getValue(),
            $context->item->getUuid()->getValue(),
            ActorRoleMap::OWNER,
        );
        (new ActorStoreAssert($this->getEntityProbe()))->assertStored(
            $context->actor->getUuid()->getValue(),
            $context->actor->getName()->getValue(),
            $context->actor->getDescription()->getValue(),
            $context->actor->getType()->getValue(),
            $context->actor->getRoles()->getValue(),
            2,
        );
    }

    public function testItReturnsNotFoundWhenActorDoesNotExist(): void
    {
        $item = ItemMother::create();
        $uuid = Uuid::uuid4()->toString();
        $payload = SetActorItemRoleRequestFactory::valid(1);

        $response = $this->actorClient()->setActorItemRole($uuid, $item->getUuid()->getValue(), $payload);

        ResponseAssert::assertError($response, Response::HTTP_NOT_FOUND, 'Entity not found.');
    }

    public function testItReturnsNotFoundWhenItemDoesNotExist(): void
    {
        $actor = ActorMother::create();
        $itemUuid = Uuid::uuid4()->toString();
        $payload = SetActorItemRoleRequestFactory::valid($actor->getVersion()->getValue());

        $response = $this->actorClient()->setActorItemRole($actor->getUuid()->getValue(), $itemUuid, $payload);

        ResponseAssert::assertError($response, Response::HTTP_NOT_FOUND, 'Entity not found.');
    }

    public function testItReturnsValidationErrorWhenRoleIsInvalid(): void
    {
        $context = (new ActorAndItemFixture())->build()->getContext();
        $payload = SetActorItemRoleRequestFactory::invalidRole($context->actor->getVersion()->getValue());

        $response = $this->actorClient()->setActorItemRole(
            $context->actor->getUuid()->getValue(),
            $context->item->getUuid()->getValue(),
            $payload,
        );

        ResponseAssert::assertErrorContains($response, Response::HTTP_UNPROCESSABLE_ENTITY, 'is not available');
    }

    public function testItReturnsConflictWhenVersionDoesNotMatch(): void
    {
        $context = (new ActorAndItemFixture())->build()->getContext();
        $payload = SetActorItemRoleRequestFactory::valid($context->actor->getVersion()->getValue() + 1);

        $response = $this->actorClient()->setActorItemRole(
            $context->actor->getUuid()->getValue(),
            $context->item->getUuid()->getValue(),
            $payload,
        );

        ResponseAssert::assertErrorContains($response, Response::HTTP_CONFLICT, 'Version mismatch');
    }
}
