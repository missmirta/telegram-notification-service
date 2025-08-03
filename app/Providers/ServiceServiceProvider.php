<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\NotifyCommand\Contracts\TaskClientInterface;
use App\Services\NotifyCommand\Contracts\TelegramClientInterface;
use App\Services\NotifyCommand\JsonPlaceholderTaskClient;
use App\Services\NotifyCommand\TelegramHttpClient;
use App\Services\Webhooks\Contracts\WebhookRequestServiceInterface;
use App\Services\Webhooks\Contracts\WebhookServiceInterface;
use App\Services\Webhooks\WebhookRequestService;
use App\Services\Webhooks\WebhookService;
use Illuminate\Support\ServiceProvider;

class ServiceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(WebhookRequestServiceInterface::class, WebhookRequestService::class);
        $this->app->bind(WebhookServiceInterface::class, WebhookService::class);
        $this->app->bind(TaskClientInterface::class, JsonPlaceholderTaskClient::class);
        $this->app->bind(TelegramClientInterface::class, TelegramHttpClient::class);
    }
}
