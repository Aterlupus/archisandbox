<?php

declare(strict_types=1);

namespace App\Tests\Api\Actor\Test\Http;

use App\Tests\Api\Actor\ActorTestCase;
use App\Tests\Api\Actor\Arrange\Fixture\ActorWithItemRoleFixture;
use App\Tests\Api\Actor\Arrange\Mother\ActorMother;
use App\Tests\Api\Shared\Arrange\RequestFactory\DeleteVersionedEntityRequestFactory;
use App\Tests\Api\Actor\Assert\ActorStoreAssert;
use App\Tests\Api\Framework\Assert\ResponseAssert;
use Ramsey\Uuid\Uuid;
use Symfony\Component\HttpFoundation\Response;

final class DeleteActorTest extends ActorTestCase
{
    public function testItDeletesActor(): void
    {
        $actor = ActorMother::create();
        $payload = DeleteVersionedEntityRequestFactory::valid($actor->getVersion()->getValue());

        $response = $this->actorClient()->deleteActor($actor->getUuid()->getValue(), $payload);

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

        $response = $this->actorClient()->deleteActor($uuid, $payload);

        ResponseAssert::assertError($response, Response::HTTP_NOT_FOUND, 'Entity not found.');
    }

    public function testItReturnsConflictWhenVersionDoesNotMatch(): void
    {
        $actor = ActorMother::create();
        $payload = DeleteVersionedEntityRequestFactory::valid($actor->getVersion()->getValue() + 1);

        $response = $this->actorClient()->deleteActor($actor->getUuid()->getValue(), $payload);

        ResponseAssert::assertErrorContains($response, Response::HTTP_CONFLICT, 'Version mismatch');
    }

    public function testItReturnsConflictWhenActorHasItemRoleAssignments(): void
    {
        $context = (new ActorWithItemRoleFixture())->build()->getContext();
        $payload = DeleteVersionedEntityRequestFactory::valid($context->actor->getVersion()->getValue());

        $response = $this->actorClient()->deleteActor($context->actor->getUuid()->getValue(), $payload);

        ResponseAssert::assertError(
            $response,
            Response::HTTP_CONFLICT,
            'Actor cannot be deleted because it has item-specific role assignments.',
        );
        (new ActorStoreAssert($this->getEntityProbe()))->assertCount(1);
    }
}
