<?php

declare(strict_types=1);

namespace App\Services\NotifyCommand\Contracts;

use Illuminate\Support\Collection;

interface TaskClientInterface
{
    public function fetchUncompleted(array $userIds): Collection;
}
