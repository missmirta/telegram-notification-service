<?php

declare(strict_types=1);

namespace App\Services\NotifyCommand;

use App\Services\NotifyCommand\Contracts\TelegramClientInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramHttpClient implements TelegramClientInterface
{
    protected string $token;
    protected string $baseUrl;

    public function __construct()
    {
        $this->token = config('telegram.telegram.bot_token');
        $this->baseUrl = "https://api.telegram.org/bot{$this->token}";
    }

    public function sendMessage(int|string $chatId, string $text): void
    {
        $url = "{$this->baseUrl}/sendMessage";

        try {
            $response = Http::post($url, [
                'chat_id' => $chatId,
                'text' => $text,
            ]);

            if ($response->failed()) {
                Log::warning('Telegram sendMessage failed', [
                    'chat_id' => $chatId,
                    'response' => $response->body(),
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Telegram sendMessage exception', [
                'chat_id' => $chatId,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
