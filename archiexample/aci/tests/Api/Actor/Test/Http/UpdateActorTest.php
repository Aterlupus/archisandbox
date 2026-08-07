<?php

declare(strict_types=1);

namespace App\Tests\Api\Actor\Test\Http;

use App\Tests\Api\Actor\ActorTestCase;
use App\Tests\Api\Actor\Arrange\Mother\ActorMother;
use App\Tests\Api\Actor\Arrange\RequestFactory\UpdateActorRequestFactory;
use App\Tests\Api\Actor\Assert\ActorStoreAssert;
use App\Tests\Api\Framework\Assert\ResponseAssert;
use Ramsey\Uuid\Uuid;
use Src\Actor\Domain\Data\ActorRoleMap;
use Symfony\Component\HttpFoundation\Response;

final class UpdateActorTest extends ActorTestCase
{
    public function testItUpdatesActor(): void
    {
        $actor = ActorMother::create();
        $payload = UpdateActorRequestFactory::valid($actor->getVersion()->getValue());

        $response = $this->actorClient()->updateActor($actor->getUuid()->getValue(), $payload);

        $this->assertResponse($response)
            ->hasStatus(Response::HTTP_OK)
            ->hasJsonContentType();

        $body = $response->getJsonBody();
        self::assertIsArray($body);
        self::assertSame($payload['name'], $body['name']);
        self::assertSame(2, $body['version']);

        (new ActorStoreAssert($this->getEntityProbe()))->assertStored(
            $actor->getUuid()->getValue(),
            $payload['name'],
            $payload['description'],
            $payload['type'],
            $payload['roles'],
            2,
        );
    }

    public function testItReturnsNotFoundWhenActorDoesNotExist(): void
    {
        $uuid = Uuid::uuid4()->toString();
        $payload = UpdateActorRequestFactory::valid(1);

        $response = $this->actorClient()->updateActor($uuid, $payload);

        ResponseAssert::assertError($response, Response::HTTP_NOT_FOUND, 'Entity not found.');
    }

    public function testItReturnsConflictWhenVersionDoesNotMatch(): void
    {
        $actor = ActorMother::create();
        $payload = UpdateActorRequestFactory::valid($actor->getVersion()->getValue() + 1);

        $response = $this->actorClient()->updateActor($actor->getUuid()->getValue(), $payload);

        ResponseAssert::assertErrorContains($response, Response::HTTP_CONFLICT, 'Version mismatch');
    }

    public function testItReturnsValidationErrorWhenNameIsEmpty(): void
    {
        $actor = ActorMother::create();
        $payload = UpdateActorRequestFactory::valid($actor->getVersion()->getValue(), name: '');

        $response = $this->actorClient()->updateActor($actor->getUuid()->getValue(), $payload);

        ResponseAssert::assertError($response, Response::HTTP_UNPROCESSABLE_ENTITY, 'Name cannot be empty.');
    }

    public function testItReturnsValidationErrorWhenTypeIsInvalid(): void
    {
        $actor = ActorMother::create();
        $payload = UpdateActorRequestFactory::valid($actor->getVersion()->getValue(), type: 'invalid-type');

        $response = $this->actorClient()->updateActor($actor->getUuid()->getValue(), $payload);

        ResponseAssert::assertErrorContains($response, Response::HTTP_UNPROCESSABLE_ENTITY, 'is not available');
    }

    public function testItReturnsValidationErrorWhenRolesAreNotUnique(): void
    {
        $actor = ActorMother::create();
        $payload = UpdateActorRequestFactory::valid(
            $actor->getVersion()->getValue(),
            roles: [ActorRoleMap::OWNER, ActorRoleMap::OWNER],
        );

        $response = $this->actorClient()->updateActor($actor->getUuid()->getValue(), $payload);

        ResponseAssert::assertError($response, Response::HTTP_UNPROCESSABLE_ENTITY, 'Roles must be unique.');
    }
}
