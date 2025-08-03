<?php

declare(strict_types=1);

namespace App\Repositories\Common;

use Illuminate\Database\Eloquent\Builder;

interface QueryCriteriaInterface
{
    public function apply(Builder $query): Builder;
}
