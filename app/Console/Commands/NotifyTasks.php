<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Jobs\SendTelegramNotification;
use App\Services\NotifyCommand\Contracts\TaskClientInterface;
use App\Services\UserService;
use Illuminate\Console\Command;

class NotifyTasks extends Command
{
    protected $signature = 'notify:tasks';
    protected $description = 'Notify users about tasks via Telegram';

    public function __construct(
        protected TaskClientInterface $taskClient,
        protected UserService $userService,
    ) {
        parent::__construct();
    }

    public function handle(): void
    {
        $users = $this->userService->getSubscribedTelegramUsers();
        $userIds = $users->pluck('id')->toArray();

        $tasks = $this->taskClient->fetchUncompleted($userIds);

        foreach ($users as $user) {
            SendTelegramNotification::dispatch($user->telegram_id, $tasks->toArray());
        }
    }
}
