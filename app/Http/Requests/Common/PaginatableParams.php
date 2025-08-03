<?php

declare(strict_types=1);

namespace App\Http\Requests\Common;

interface PaginatableParams
{
    public function page(): int;
    public function pageSize(): int;
}
