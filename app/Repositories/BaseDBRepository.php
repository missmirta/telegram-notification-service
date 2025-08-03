<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Http\Requests\Common\PaginatableParams;
use App\Repositories\Common\QueryCriteriaInterface;
use Closure;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

abstract class BaseDBRepository implements BaseRepositoryInterface
{
    public const WITH_DEFAULT = [];
    public const COLUMNS_DEFAULT = ['*'];

    abstract protected function getModel(): Model;

    public function makeQuery(array $criteria = [], array $with = [], array $columns = ['*']): Builder
    {
        $builder = $this->getQueryBuilder();
        $builder->select($columns);
        $builder->with($with);
        $this->applyCriterias($criteria, $builder);

        return $builder;
    }

    /**
     * @param PaginatableParams $paginationParams
     * @param QueryCriteriaInterface[] $criterias
     * @param string[] $with
     * @param string[] $columns
     * @return LengthAwarePaginator
     */
    public function getPaginated(
        PaginatableParams $paginationParams,
        array $criterias,
        array $with = [],
        array $columns = ['*']
    ): LengthAwarePaginator {
        return $this->makeQuery($criterias, $with, $columns)
            ->paginate($paginationParams->pageSize(), $paginationParams->page());
    }

    public function create(array $inputData): Model
    {
        return $this->getQueryBuilder()->create($inputData);
    }

    /**
     * {@inheritDoc}
     */
    public function make(array $inputData): Model
    {
        return $this->getQueryBuilder()->make($inputData);
    }

    public function update(int|string $id, array $inputData): Model
    {
        $model = $this->getById($id);
        $model->fill($inputData);
        $model->save();

        return $model;
    }

    public function updateOrCreate(int|string|null $id, array $inputData): Model
    {
        if (!is_null($id) && $this->getById($id)) {
            return $this->update($id, $inputData);
        }

        return $this->create($inputData);
    }

    public function getById(
        string|int $id,
        ?array $with = null,
        ?array $columns = null,
        ?Closure $queryHook = null
    ): Model {
        $with = $with ?? $this::WITH_DEFAULT;
        $columns = $columns ?? $this::COLUMNS_DEFAULT;

        $builder = $this->makeQuery([], $with, $columns);

        if ($queryHook instanceof Closure) {
            $queryHook($builder);
        }

        return $builder->findOrFail($id);
    }

    public function findMany(array $ids, array $with = [], array $columns = [], Closure $queryHook = null): Collection
    {
        $with = empty($with) ? $this::WITH_DEFAULT : $with;
        $columns = empty($columns) ? $this::COLUMNS_DEFAULT : $columns;

        $builder = $this->makeQuery([], $with, $columns);

        if ($queryHook instanceof Closure) {
            $queryHook($builder);
        }

        return $builder->findMany($ids);
    }

    public function delete(int|string $id): void
    {
        $this->getById($id)->delete();
    }

    /**
     * @param QueryCriteriaInterface[] $criterias
     * @param string[] $with
     * @param string[] $columns
     * @return Collection
     */
    public function getAll(array $criterias = [], ?array $with = null, ?array $columns = null): Collection
    {
        $with = $with ?? $this::WITH_DEFAULT;
        $columns = $columns ?? $this::COLUMNS_DEFAULT;

        return $this->makeQuery($criterias, $with, $columns)->get();
    }

    /**
     * @inheritDoc
     */
    public function exists(array $criteria = []): bool
    {
        return $this->makeQuery($criteria)->exists();
    }

    protected function getQueryBuilder(): Builder
    {
        return $this->getModel()->newQuery();
    }

    /**
     * @param QueryCriteriaInterface[] $criterias
     * @param Builder $qb
     * @return void
     */
    protected function applyCriterias(array $criterias, Builder $qb): void
    {
        foreach ($criterias as $criteria) {
            $criteria->apply($qb);
        }
    }
}
