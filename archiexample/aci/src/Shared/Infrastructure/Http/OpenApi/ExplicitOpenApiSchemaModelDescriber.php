<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Http\OpenApi;

use Nelmio\ApiDocBundle\Model\Model;
use Nelmio\ApiDocBundle\ModelDescriber\ModelDescriberInterface;
use OpenApi\Attributes as OA;
use OpenApi\Generator;
use OpenApi\Annotations as Annotations;
use ReflectionClass;
use Symfony\Component\TypeInfo\Type\ObjectType;

/**
 * Prefer class-level #[OA\Schema(properties: …)] over PropertyInfo reflection.
 * Keeps path-only Request constructor fields out of request-body schemas without #[Groups].
 */
final class ExplicitOpenApiSchemaModelDescriber implements ModelDescriberInterface
{
    public function supports(Model $model): bool
    {
        $type = $model->getTypeInfo();
        if (!$type instanceof ObjectType || !class_exists($type->getClassName())) {
            return false;
        }

        $attributes = (new ReflectionClass($type->getClassName()))->getAttributes(OA\Schema::class);
        if ([] === $attributes) {
            return false;
        }

        /** @var OA\Schema $oaSchema */
        $oaSchema = $attributes[0]->newInstance();

        return Generator::UNDEFINED !== $oaSchema->properties
            && \is_array($oaSchema->properties)
            && [] !== $oaSchema->properties;
    }

    public function describe(Model $model, Annotations\Schema $schema): void
    {
        $type = $model->getTypeInfo();
        if (!$type instanceof ObjectType) {
            return;
        }

        /** @var OA\Schema $oaSchema */
        $oaSchema = (new ReflectionClass($type->getClassName()))
            ->getAttributes(OA\Schema::class)[0]
            ->newInstance();

        $schema->mergeProperties($oaSchema);

        if (Generator::UNDEFINED === $schema->type) {
            $schema->type = 'object';
        }
    }
}
