<?php
declare(strict_types=1);

namespace Src\Aci\Application\Collection\CreateCollection;

use Src\Shared\Application\CQRS\CommandInterface;

readonly class CreateCollectionCommand implements CommandInterface
{
    public function __construct(
        private string $name,
        private string $description,
    ) {}

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }
}
