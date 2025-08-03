<?php

declare(strict_types=1);

namespace App\Repositories\User\Criteria;

use App\Models\UserInterface;
use App\Repositories\Common\QueryCriteriaInterface;
use Illuminate\Database\Eloquent\Builder;

readonly class TelegramIdNotNullCriteria implements QueryCriteriaInterface
{
    private function __construct()
    {
    }

    public static function make(): self
    {
        return new self();
    }

    public function apply(Builder $query): Builder
    {
        $query->whereNotNull($query->qualifyColumn(UserInterface::TELEGRAM_ID_ATTRIBUTE));

        return $query;
    }
}
