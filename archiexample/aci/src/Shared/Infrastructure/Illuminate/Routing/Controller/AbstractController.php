<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Illuminate\Routing\Controller;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Src\Shared\Application\Bus\CommandBusInterface;
use Src\Shared\Application\Bus\QueryBusInterface;
use Src\Shared\Application\CQRS\CommandInterface;
use Src\Shared\Application\CQRS\QueryInterface;
use Src\Shared\Domain\UuidGeneratorInterface;
use Src\Shared\Infrastructure\Illuminate\Foundation\Http\AbstractFormRequest;
use Src\User\Application\GetByUuid\GetUserByUuidQuery;
use Src\User\Application\Response\UserResponse;
use Src\User\Infrastructure\Illuminate\Database\Eloquent\UserModel;

abstract class AbstractController extends Controller
{
    public function __construct(
        private readonly UuidGeneratorInterface $uuidGenerator,
        private readonly CommandBusInterface $commandBus,
        private readonly QueryBusInterface $queryBus,
    ) {}

    /**
     * @throws ValidationException
     */
    protected function getValidatedRequestData(
        AbstractFormRequest $request,
        ?string $field = null,
    ): mixed {
        $this->validateRequest($request);

        if (null === $field) {
            return $request->getValidatedData();
        } else {
            return $request->getValidatedData()[$field] ?? null;
        }
    }

    /**
     * @throws ValidationException
     */
    protected function validateRequest(AbstractFormRequest $request): void
    {
        if ($request->isValidationFailed()) {
            throw new ValidationException($request->getRequestValidator());
        }
    }

    protected function generateUuid(): string
    {
        return $this->uuidGenerator->generate();
    }

    protected static function getCurrentUserUuid(): ?string
    {
        /** @var UserModel $model */
        $model = Auth::user();
        return $model?->uuid;
    }

    protected function getCurrentUserResponse(): UserResponse
    {
        return $this->dispatchQuery(
            new GetUserByUuidQuery(self::getCurrentUserUuid())
        );
    }

    protected function dispatchCommand(CommandInterface $command): void
    {
        $this->commandBus->dispatch($command);
    }

    protected function dispatchQuery(QueryInterface $query): mixed
    {
        return $this->queryBus->dispatch($query);
    }
}
