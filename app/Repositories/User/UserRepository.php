<?php

declare(strict_types=1);

namespace App\Repositories\User;

use App\Models\User;
use App\Repositories\BaseDBRepository;
use App\Repositories\User\Contracts\RepositoryInterface;

class UserRepository extends BaseDBRepository implements RepositoryInterface
{
    public function __construct(private readonly User $model)
    {
    }

    protected function getModel(): User
    {
        return $this->model;
    }
}
