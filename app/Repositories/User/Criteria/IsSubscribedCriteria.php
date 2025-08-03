<?php

declare(strict_types=1);

namespace App\Repositories\User\Criteria;

use App\Models\UserInterface;
use App\Repositories\Common\QueryCriteriaInterface;
use Illuminate\Database\Eloquent\Builder;

readonly class IsSubscribedCriteria implements QueryCriteriaInterface
{
    private function __construct(private bool $isSubscribed = true)
    {
    }

    public static function make(bool $isSubscribed = true): self
    {
        return new self($isSubscribed);
    }

    public function apply(Builder $query): Builder
    {
        $query->where($query->qualifyColumn(UserInterface::SUBSCRIBED_ATTRIBUTE), $this->isSubscribed);

        return $query;
    }
}
