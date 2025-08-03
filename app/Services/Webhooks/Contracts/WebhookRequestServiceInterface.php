<?php

declare(strict_types=1);

namespace App\Services\Webhooks\Contracts;

use App\Http\Requests\WebhookRequest;
use App\Models\UserInterface;
use Illuminate\Database\Eloquent\Model;

interface WebhookRequestServiceInterface
{
    public function handleWebhook(WebhookRequest $request): UserInterface|Model;
}
