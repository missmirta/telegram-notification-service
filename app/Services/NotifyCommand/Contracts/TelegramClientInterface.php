<?php

declare(strict_types=1);

namespace App\Services\NotifyCommand\Contracts;

interface TelegramClientInterface
{
    public function sendMessage(int|string $chatId, string $text): void;
}
