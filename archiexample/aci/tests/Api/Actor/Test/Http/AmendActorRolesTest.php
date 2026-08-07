<?php

declare(strict_types=1);

namespace App\Tests\Api\Actor\Test\Http;

use App\Tests\Api\Actor\ActorRoutes;
use App\Tests\Api\Actor\ActorTestCase;
use App\Tests\Api\Actor\Arrange\Mother\ActorMother;
use App\Tests\Api\Actor\Arrange\RequestFactory\AmendActorRolesRequestFactory;
use App\Tests\Api\Actor\Assert\ActorStoreAssert;
use App\Tests\Api\Framework\Act\ApiResult;
use App\Tests\Api\Framework\Assert\ResponseAssert;
use Ramsey\Uuid\Uuid;
use Src\Actor\Domain\Data\ActorRoleMap;
use Symfony\Component\HttpFoundation\Response;

final class AmendActorRolesTest extends ActorTestCase
{
    public function testItAmendsActorRoles(): void
    {
        $actor = ActorMother::create();
        $payload = AmendActorRolesRequestFactory::valid($actor->getVersion()->getValue());

        $response = $this->actorClient()->amendActorRoles($actor->getUuid()->getValue(), $payload);

        $this->assertResponse($response)
            ->hasStatus(Response::HTTP_OK)
            ->hasJsonContentType();

        $body = $response->getJsonBody();
        self::assertIsArray($body);
        self::assertSame($payload['roles'], $body['roles']);
        self::assertSame(2, $body['version']);

        (new ActorStoreAssert($this->getEntityProbe()))->assertStored(
            $actor->getUuid()->getValue(),
            $actor->getName()->getValue(),
            $actor->getDescription()->getValue(),
            $actor->getType()->getValue(),
            $payload['roles'],
            2,
        );
    }

    public function testItReturnsNotFoundWhenActorDoesNotExist(): void
    {
        $uuid = Uuid::uuid4()->toString();
        $payload = AmendActorRolesRequestFactory::valid(1);

        $response = $this->actorClient()->amendActorRoles($uuid, $payload);

        ResponseAssert::assertError($response, Response::HTTP_NOT_FOUND, 'Entity not found.');
    }

    public function testItReturnsValidationErrorWhenRolesAreInvalid(): void
    {
        $actor = ActorMother::create();
        $payload = AmendActorRolesRequestFactory::invalidRole($actor->getVersion()->getValue());

        $response = $this->actorClient()->amendActorRoles($actor->getUuid()->getValue(), $payload);

        ResponseAssert::assertErrorContains($response, Response::HTTP_UNPROCESSABLE_ENTITY, 'is not available');
    }

    public function testItReturnsValidationErrorWhenRolesIsNotAnArray(): void
    {
        $actor = ActorMother::create();
        $payload = [
            'version' => $actor->getVersion()->getValue(),
            'roles' => ActorRoleMap::OWNER,
        ];

        $response = $this->actorClient()->amendActorRoles($actor->getUuid()->getValue(), $payload);

        ResponseAssert::assertError(
            $response,
            Response::HTTP_UNPROCESSABLE_ENTITY,
            'Field "roles" must be an array.',
        );
    }

    public function testItReturnsValidationErrorWhenRolesAreNotUnique(): void
    {
        $actor = ActorMother::create();
        $payload = AmendActorRolesRequestFactory::valid(
            $actor->getVersion()->getValue(),
            [ActorRoleMap::OWNER, ActorRoleMap::OWNER],
        );

        $response = $this->actorClient()->amendActorRoles($actor->getUuid()->getValue(), $payload);

        ResponseAssert::assertError(
            $response,
            Response::HTTP_UNPROCESSABLE_ENTITY,
            'Roles must be unique.',
        );
    }

    public function testItReturnsValidationErrorWhenRoleIsNotAString(): void
    {
        $actor = ActorMother::create();
        $payload = [
            'version' => $actor->getVersion()->getValue(),
            'roles' => [ActorRoleMap::OWNER, true],
        ];

        $response = $this->actorClient()->amendActorRoles($actor->getUuid()->getValue(), $payload);

        ResponseAssert::assertError(
            $response,
            Response::HTTP_UNPROCESSABLE_ENTITY,
            'Value "true" of type "boolean" is not string.',
        );
    }

    public function testItReturnsValidationErrorWhenRoleIsBooleanFalse(): void
    {
        $actor = ActorMother::create();
        $payload = [
            'version' => $actor->getVersion()->getValue(),
            'roles' => [false],
        ];

        $response = $this->actorClient()->amendActorRoles($actor->getUuid()->getValue(), $payload);

        ResponseAssert::assertError(
            $response,
            Response::HTTP_UNPROCESSABLE_ENTITY,
            'The value "false" is not available. Available values are: owner, viewer, consumer, producer',
        );
    }

    public function testItReturnsValidationErrorWhenBodyIsNotJsonObject(): void
    {
        $actor = ActorMother::create();
        $client = $this->getHttpClient();
        $client->request(
            'PATCH',
            ActorRoutes::actorRoles($actor->getUuid()->getValue()),
            server: [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_ACCEPT' => 'application/json',
            ],
            content: 'null',
        );

        ResponseAssert::assertError(
            new ApiResult($client->getResponse()),
            Response::HTTP_UNPROCESSABLE_ENTITY,
            'Request body must be a JSON object.',
        );
    }

    public function testItReturnsConflictWhenVersionDoesNotMatch(): void
    {
        $actor = ActorMother::create();
        $payload = AmendActorRolesRequestFactory::valid($actor->getVersion()->getValue() + 1);

        $response = $this->actorClient()->amendActorRoles($actor->getUuid()->getValue(), $payload);

        ResponseAssert::assertErrorContains($response, Response::HTTP_CONFLICT, 'Version mismatch');
    }
}
