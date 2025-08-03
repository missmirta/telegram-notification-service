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

interface BaseRepositoryInterface
{
    /**
     * @param QueryCriteriaInterface[] $criteria
     * @param string[] $with
     * @param string[] $columns
     */
    public function makeQuery(array $criteria = [], array $with = [], array $columns = ['*']): Builder;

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
        array $columns = ['*'],
    ): LengthAwarePaginator;

    public function getById(
        string|int $id,
        ?array $with = null,
        ?array $columns = null,
        Closure $queryHook = null,
    ): Model;

    public function create(array $inputData): Model;

    /**
     * Create and return an un-saved model instance.
     */
    public function make(array $inputData): Model;

    public function update(string|int $id, array $inputData): Model;

    public function delete(string|int $id): void;

    /**
     * @param QueryCriteriaInterface[] $criterias
     * @param string[] $with
     * @param string[] $columns
     * @return Collection
     */
    public function getAll(array $criterias = [], ?array $with = null, ?array $columns = null): Collection;

    public function updateOrCreate(int|string|null $id, array $inputData): Model;

    public function findMany(array $ids, array $with = [], array $columns = [], Closure $queryHook = null): Collection;

    /**
     * @param QueryCriteriaInterface[] $criteria
     */
    public function exists(array $criteria = []): bool;
}
