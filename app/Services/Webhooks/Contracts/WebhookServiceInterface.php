<?php

declare(strict_types=1);

namespace App\Services\Webhooks\Contracts;

use App\Models\UserInterface;
use App\Repositories\User\Params\WebhookParams;
use Illuminate\Database\Eloquent\Model;

interface WebhookServiceInterface
{
    public const START_COMMAND = '/start';

    public const STOP_COMMAND = '/stop';

    public function handle(WebhookParams $params): UserInterface|Model;
}
