<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Services\NotifyCommand\Contracts\TelegramClientInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendTelegramNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected string $telegramId;
    protected array $tasks;

    public function __construct($telegramId, $tasks)
    {
        $this->telegramId = $telegramId;
        $this->tasks = $tasks;
    }

    public function handle(TelegramClientInterface $telegramClient): void
    {
        $message = "Uncompleted tasks:\n";

        foreach ($this->tasks as $task) {
            $message .= "- {$task['title']}\n";
        }

        $telegramClient->sendMessage($this->telegramId, $message);
    }
}
