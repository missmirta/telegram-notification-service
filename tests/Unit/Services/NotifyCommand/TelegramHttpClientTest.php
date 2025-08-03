<?php

namespace Tests\Unit\Services\NotifyCommand;

use App\Services\NotifyCommand\TelegramHttpClient;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class TelegramHttpClientTest extends TestCase
{
    public function test_it_sends_telegram_message_successfully()
    {
        Http::fake();

        $client = new TelegramHttpClient();

        $client->sendMessage(123456, 'Test message');

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.telegram.org/bot'.config('telegram.telegram.bot_token').'/sendMessage'
                && $request['chat_id'] === 123456
                && $request['text'] === 'Test message';
        });
    }

    public function test_it_logs_warning_on_failed_response()
    {
        Http::fake([
            '*' => Http::response(['ok' => false], 400),
        ]);

        Log::shouldReceive('warning')
            ->once()
            ->withArgs(function ($message, $context) {
                return str_contains($message, 'Telegram sendMessage failed')
                    && isset($context['chat_id']);
            });

        $client = new TelegramHttpClient();
        $client->sendMessage(123456, 'Bad request');
    }

    public function test_it_logs_exception_on_throwable()
    {
        Http::fake([
            '*' => fn() => throw new \Exception('Connection failed'),
        ]);

        Log::shouldReceive('error')
            ->once()
            ->withArgs(function ($message, $context) {
                return str_contains($message, 'Telegram sendMessage exception')
                    && $context['chat_id'] === 123456
                    && str_contains($context['error'], 'Connection failed');
            });

        $client = new TelegramHttpClient();
        $client->sendMessage(123456, 'Error message');
    }
}
