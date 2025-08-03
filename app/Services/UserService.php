<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\UserInterface;
use App\Repositories\User\Contracts\RepositoryInterface;
use App\Repositories\User\Criteria\IsSubscribedCriteria;
use App\Repositories\User\Criteria\TelegramIdNotNullCriteria;
use Illuminate\Database\Eloquent\Collection;

readonly class UserService
{
    public function __construct(
        private RepositoryInterface $repository
    )
    {
    }

    public function getSubscribedTelegramUsers(): Collection
    {
        return $this->repository->makeQuery([
            TelegramIdNotNullCriteria::make(),
            IsSubscribedCriteria::make()
        ],
        [],
        [
            UserInterface::TABLE . '.*'
        ])->get();
    }
}
