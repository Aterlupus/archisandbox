<?php
declare(strict_types=1);

namespace Src\Shared\Infrastructure\Repository;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;
use Src\Shared\Domain\Aggregate\AggregateObject\AbstractAggregateArrayObject;
use Src\Shared\Domain\Repository\EntityRepositoryInterface;
use Src\Shared\Domain\Repository\Exception\InvalidSortingDirectionException;
use Src\Shared\Domain\Transaction\TransactionManager;
use Src\Shared\Infrastructure\Bus\EventBusTrait;
use Src\Shared\Infrastructure\Event\Repository\ModelDeletedEvent;
use Src\Shared\Infrastructure\Event\Repository\ModelSavedEvent;
use Src\Shared\Infrastructure\Repository\Cache\RepositoryModelCacheRegister;

/**
 * @method AbstractAggregateArrayObject|null findOneById(string $id)
 * @method AbstractAggregateArrayObject|null findOneByUuid(string $uuid)
 * @method void save(object)
 * @method void delete(object)
 */
abstract readonly class AbstractRepository implements EntityRepositoryInterface
{
    use RepositoryCacheTrait, EventBusTrait;

    protected const string DATETIME_FORMAT = 'Y-m-d H:i:s';

    private const int DEFAULT_PAGE_SIZE = 10;

    abstract protected static function getModelClass(): Model|string;

    abstract public static function getDomainModelClass(): AbstractAggregateArrayObject|string;

    protected static function getDefaultSorting(): array { return []; }

    public function findOneBy(array $criteria): ?AbstractAggregateArrayObject
    {
        if ($this->isQueryCacheable($criteria)) {
            $model = $this->getCachedModel($criteria);
        } else {
            $model = $this->findModel($criteria);
        }

        if (null !== $model) {
            return static::convertModelToDomainEntity($model);
        } else {
            return null;
        }
    }

    /**
     * @throws InvalidSortingDirectionException
     */
    public function findBy(array $criteria, array $orderBy = []): array
    {
        $query = static::getQuery();
        self::applyCriteria($query, $criteria);
        self::applySort($query, $orderBy);

        $models = $query->get();

        return self::convertModelsToDomainEntities($models);
    }

    /**
     * @throws InvalidSortingDirectionException
     */
    public function searchBy(
        ?array $ids = [],
        array $criteria = [],
        ?array $phrases = null,
        ?array $phraseFields = null,
        ?int $page = null,
        ?int $pageSize = null,
        ?array $sort = null,
        ?bool $useTransaction = true,
    ): array {
        if ($useTransaction)
            TransactionManager::startTransaction();

        $query = self::searchByQuery(
            $ids,
            $criteria,
            $phrases,
            $phraseFields,
            $page,
            $pageSize,
            $sort,
        );

        $models = $query->get();

        if ($useTransaction)
            TransactionManager::commitTransaction();

        return self::convertModelsToDomainEntities($models);
    }

    /**
     * @throws InvalidSortingDirectionException
     */
    public function searchByQuery(
        ?array $ids = [],
        array $criteria = [],
        ?array $phrases = null,
        ?array $phraseFields = null,
        ?int $page = null,
        ?int $pageSize = null,
        ?array $sort = null,
    ): Builder {
        $query = static::getQuery();

        self::applyIdIn($query, $ids);
        self::applySearchCriteria($query, $criteria);
        self::applyPhraseLike($query, $phrases, $phraseFields);

        self::applyPagination($query, $page, $pageSize);

        self::applySort($query, $sort ?? static::getDefaultSorting());

        return $query;
    }

    public function countBy(
        ?array $ids = [],
        array $criteria = [],
        ?array $phrases = null,
        ?array $phraseFields = null,
    ): int {
        TransactionManager::startTransaction();

        $query = self::countByQuery(
            $ids,
            $criteria,
            $phrases,
            $phraseFields,
        );

        $count = $query->count();

        TransactionManager::commitTransaction();

        return $count;
    }

    public function countByQuery(
        ?array $ids = [],
        array $criteria = [],
        ?array $phrases = null,
        ?array $phraseFields = null,
    ): Builder {
        $query = static::getQuery();

        self::applyIdIn($query, $ids);
        self::applySearchCriteria($query, $criteria);
        self::applyPhraseLike($query, $phrases, $phraseFields);

        return $query;
    }

    /**
     * @param AbstractAggregateArrayObject&object $domainModel
     */
    protected function saveModel(object $domainModel): void
    {
        $model = self::getModelForSave($domainModel);
        $model->forceFill($domainModel->jsonSerialize());
        $model->save();

        $this->dispatchAggregatedEvents($domainModel);
        $this->dispatchEvent(new ModelSavedEvent($model)); // setCacheModel overwrites associated data, making ModelSavedCacheEventListener invalidation unnecessary here
        $this->setCacheModel($model);
        RepositoryModelCacheRegister::add($model);
    }

    protected function getModelForSave(object $domainModel)
    {
        $model = $this->findModel(['uuid' => $domainModel->getUuid()->getValue()]);

        if (null !== $model) {
            return $model;
        } else {
            return new (static::getModelClass());
        }
    }

    protected function deleteModel(object $domainModel): void
    {
        $model = $this->findModel(['uuid' => $domainModel->getUuid()->getValue()]);
        $model->delete();

        $this->dispatchEvent(new ModelDeletedEvent($model));
    }

    /**
     * @return Builder&Model&object|null
     */
    public function findModel(array $criteria): ?object
    {
        TransactionManager::startTransaction();

        $query = static::getQuery();
        self::applyCriteria($query, $criteria);

        $result = $query->first();

        TransactionManager::commitTransaction();

        return $result;
    }

    private static function applyCriteria(Builder $query, array $criteria): Builder
    {
        foreach ($criteria as $key => $value) {
            if (is_array($value)) {
                $query->whereIn($key, $value);
            } else {
                $query->where($key, $value);
            }
        }

        return $query;
    }

    protected static function applyIdIn(Builder $query, ?array $ids): void
    {
        foreach ($ids ?? [] as $id) {
            $query->orWhere('id', '=', $id);
        }
    }

    protected static function applyUuidIn(Builder $query, ?array $uuids): void
    {
        foreach ($uuids ?? [] as $uuid) {
            $query->orWhere('uuid', '=', $uuid);
        }
    }

    protected static function applySearchCriteria(Builder $query, array $criteria): void
    {
        if (isset($criteria['uuid'])) {
            foreach ($criteria['uuid'] as $uuid) {
                $query->orWhere('uuid', '=', $uuid);
            }
            unset($criteria['uuid']);
        }

        self::applyCriteriaInLike($query, $criteria);
    }

    protected static function applyCriteriaInLike(Builder $query, array $criteria): void
    {
        foreach ($criteria as $key => $value) {
            $value = is_array($value) ? $value : [$value];
            foreach ($value as $item) {
                if (false === empty($item)) {
                    $query->orWhere($key, 'like', "%$item%");
                }
            }
        }
    }

    protected static function applyPhraseLike(Builder $query, ?array $phrases, ?array $phraseFields = null): void
    {
        if (null !== $phrases && null === $phraseFields) {
            throw new InvalidArgumentException(sprintf('"phraseFields" argument must be provided if "phrases" argument is provided for %s\'s %s', static::class, __METHOD__));
        }

        foreach ($phrases ?? [] as $value) {
            foreach ($phraseFields as $phraseField) {
                $query->orWhere($phraseField, 'like', "%$value%");
            }
        }
    }

    /**
     * @throws InvalidSortingDirectionException
     */
    private static function applySort(Builder $query, array $orderBy): Builder
    {
        foreach ($orderBy as $key => $value) {
            self::assertIsValidSortingDirection($value);
            $query->orderBy($key, $value);
        }

        return $query;
    }

    /**
     * @throws InvalidSortingDirectionException
     */
    private static function assertIsValidSortingDirection(string $direction): void
    {
        if (false === in_array($direction, ['asc', 'desc'])) {
            throw new InvalidSortingDirectionException($direction);
        }
    }

    protected static function applyPagination(Builder $query, ?int $page, ?int $pageSize): void
    {
        $pageSize ??= self::DEFAULT_PAGE_SIZE;
        $page ??= 1;

        $query->forPage($page, $pageSize);
    }

    protected static function getQuery(): Builder
    {
        return static::getModelClass()::query();
    }

    protected static function convertModelsToDomainEntities(Collection $models): array
    {
        return array_map(
            fn(Model $model) => static::convertModelToDomainEntity($model),
            $models->all()
        );
    }

    protected static function convertModelToDomainEntity(Model $model): AbstractAggregateArrayObject
    {
        return static::getDomainModelClass()::createFromArrayOfPrimitives(
            $model->toArray()
        );
    }
}
