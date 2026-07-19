<?php

declare(strict_types=1);

namespace App\Tests\Api\Aci\Test\Http;

use App\Tests\Api\Aci\AciTestCase;
use App\Tests\Api\Aci\Arrange\Mother\ActorMother;
use App\Tests\Api\Aci\Arrange\RequestFactory\AmendActorRolesRequestFactory;
use App\Tests\Api\Aci\Assert\ActorStoreAssert;
use App\Tests\Api\Framework\Assert\ResponseAssert;
use Ramsey\Uuid\Uuid;
use Symfony\Component\HttpFoundation\Response;

final class AmendActorRolesTest extends AciTestCase
{
    public function testItAmendsActorRoles(): void
    {
        $actor = ActorMother::create();
        $payload = AmendActorRolesRequestFactory::valid($actor->getVersion()->getValue());

        $response = $this->aciClient()->amendActorRoles($actor->getUuid()->getValue(), $payload);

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

        $response = $this->aciClient()->amendActorRoles($uuid, $payload);

        ResponseAssert::assertError($response, Response::HTTP_NOT_FOUND, 'Entity not found.');
    }

    public function testItReturnsValidationErrorWhenRolesAreInvalid(): void
    {
        $actor = ActorMother::create();
        $payload = [
            'version' => $actor->getVersion()->getValue(),
            'roles' => ['invalid-role'],
        ];

        $response = $this->aciClient()->amendActorRoles($actor->getUuid()->getValue(), $payload);

        ResponseAssert::assertErrorContains($response, Response::HTTP_UNPROCESSABLE_ENTITY, 'is not available');
    }

    public function testItReturnsConflictWhenVersionDoesNotMatch(): void
    {
        $actor = ActorMother::create();
        $payload = AmendActorRolesRequestFactory::valid($actor->getVersion()->getValue() + 1);

        $response = $this->aciClient()->amendActorRoles($actor->getUuid()->getValue(), $payload);

        ResponseAssert::assertErrorContains($response, Response::HTTP_CONFLICT, 'Version mismatch');
    }
}
