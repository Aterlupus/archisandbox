<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci\Test\Http;

use App\Tests\Api\Aci\AciTestCase;
use App\Tests\Api\Aci\Arrange\RequestFactory\CreateActorRequestFactory;
use App\Tests\Api\Aci\Assert\ActorStoreAssert;
use App\Tests\Api\Framework\Assert\ResponseAssert;
use Src\Actor\Domain\Data\ActorRoleMap;
use Src\Actor\Domain\Data\ActorTypeMap;
use Symfony\Component\HttpFoundation\Response;

final class CreateActorTest extends AciTestCase
{
    public function testItCreatesActor(): void
    {
        $payload = CreateActorRequestFactory::valid();

        $response = $this->aciClient()->createActor($payload);

        $this->assertResponse($response)
            ->hasStatus(Response::HTTP_CREATED)
            ->hasJsonContentType();

        $body = $response->getJsonBody();
        self::assertIsArray($body);
        self::assertArrayHasKey('uuid', $body);
        self::assertSame($payload['name'], $body['name']);
        self::assertSame($payload['description'], $body['description']);
        self::assertSame($payload['type'], $body['type']);
        self::assertSame($payload['roles'], $body['roles']);
        self::assertSame(1, $body['version']);

        (new ActorStoreAssert($this->getEntityProbe()))->assertStored(
            $body['uuid'],
            $payload['name'],
            $payload['description'],
            $payload['type'],
            $payload['roles'],
        );
    }

    public function testItReturnsValidationErrorWhenNameIsEmpty(): void
    {
        $payload = CreateActorRequestFactory::valid(name: '');

        $response = $this->aciClient()->createActor($payload);

        ResponseAssert::assertError($response, Response::HTTP_UNPROCESSABLE_ENTITY, 'Name cannot be empty.');
        (new ActorStoreAssert($this->getEntityProbe()))->assertCount(0);
    }

    public function testItReturnsValidationErrorWhenTypeIsInvalid(): void
    {
        $payload = CreateActorRequestFactory::valid(type: 'invalid-type');

        $response = $this->aciClient()->createActor($payload);

        ResponseAssert::assertErrorContains($response, Response::HTTP_UNPROCESSABLE_ENTITY, 'is not available');
        (new ActorStoreAssert($this->getEntityProbe()))->assertCount(0);
    }

    public function testItReturnsValidationErrorWhenRolesAreNotUnique(): void
    {
        $payload = CreateActorRequestFactory::valid(roles: [ActorRoleMap::OWNER, ActorRoleMap::OWNER]);

        $response = $this->aciClient()->createActor($payload);

        ResponseAssert::assertError($response, Response::HTTP_UNPROCESSABLE_ENTITY, 'Roles must be unique.');
        (new ActorStoreAssert($this->getEntityProbe()))->assertCount(0);
    }

    public function testItReturnsValidationErrorWhenRoleIsInvalid(): void
    {
        $payload = CreateActorRequestFactory::valid(roles: ['invalid-role']);

        $response = $this->aciClient()->createActor($payload);

        ResponseAssert::assertErrorContains($response, Response::HTTP_UNPROCESSABLE_ENTITY, 'is not available');
        (new ActorStoreAssert($this->getEntityProbe()))->assertCount(0);
    }

    public function testItReturnsValidationErrorWhenRequiredFieldIsMissing(): void
    {
        $response = $this->aciClient()->createActor([
            'name' => 'Actor without roles',
            'description' => 'Description',
            'type' => ActorTypeMap::PERSON,
        ]);

        ResponseAssert::assertErrorContains(
            $response,
            Response::HTTP_UNPROCESSABLE_ENTITY,
            'Missing required field "roles".',
        );
        (new ActorStoreAssert($this->getEntityProbe()))->assertCount(0);
    }
}
