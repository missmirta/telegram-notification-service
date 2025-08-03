<?php

declare(strict_types=1);

namespace App\Services\Webhooks;

use App\Http\Requests\WebhookRequest;
use App\Models\UserInterface;
use App\Services\Webhooks\Contracts\WebhookRequestServiceInterface;
use App\Services\Webhooks\Contracts\WebhookServiceInterface;
use Illuminate\Database\Eloquent\Model;

readonly class WebhookRequestService implements WebhookRequestServiceInterface
{
    public function __construct(private WebhookServiceInterface $service)
    {
    }

    public function handleWebhook(WebhookRequest $request): UserInterface|Model
    {
        return $this->service->handle($request->getParams());
    }
}
