<?php

declare(strict_types=1);

namespace App\Services\Webhooks;

use App\Models\UserInterface;
use App\Repositories\User\Contracts\RepositoryInterface;
use App\Repositories\User\Criteria\TelegramIdCriteria;
use App\Repositories\User\Params\WebhookParams;
use App\Services\Webhooks\Contracts\WebhookServiceInterface;
use Illuminate\Database\Eloquent\Model;

readonly class WebhookService implements WebhookServiceInterface
{
    public function __construct(
        private RepositoryInterface $repository
    )
    {
    }

    public function handle(WebhookParams $params): UserInterface|Model
    {
        return match ($params->getText()) {
            self::START_COMMAND =>$this->performAction($params),
            self::STOP_COMMAND => $this->performAction($params, false)
        };
    }

    private function getUser(int $id): ?UserInterface
    {
        return $this->repository->makeQuery(
            [
                TelegramIdCriteria::make($id)
            ],
            [],
            [
                UserInterface::TABLE . '.*'
            ]
        )->first();
    }

    private function performAction(WebhookParams $params, bool $isSubscribed = true): UserInterface|Model
    {
        $user = $this->getUser($params->getTelegramId());

        return $this->repository->updateOrCreate($user?->getKey(), [
            UserInterface::TELEGRAM_ID_ATTRIBUTE => $params->getTelegramId(),
            UserInterface::NAME_ATTRIBUTE => $params->getName(),
            UserInterface::SUBSCRIBED_ATTRIBUTE => $isSubscribed
        ]);
    }
}
