<?php

declare(strict_types=1);

namespace App\Repositories\User\Criteria;

use App\Models\UserInterface;
use App\Repositories\Common\QueryCriteriaInterface;
use Illuminate\Database\Eloquent\Builder;

readonly class TelegramIdCriteria implements QueryCriteriaInterface
{
    private function __construct(private int $telegramId)
    {
    }

    public static function make(int $telegramId): self
    {
        return new self($telegramId);
    }

    public function apply(Builder $query): Builder
    {
        $query->where($query->qualifyColumn(UserInterface::TELEGRAM_ID_ATTRIBUTE), $this->telegramId);

        return $query;
    }
}
