<?php

declare(strict_types=1);

namespace App\Repositories\User\Params;

readonly class WebhookParams
{
    private function __construct(
        private string $text,
        private int $telegramId,
        private string $name,
    ) {
    }

    public static function make(
        string $text,
        int $telegramId,
        string $name,
    ): WebhookParams
    {
        return new static($text, $telegramId, $name);
    }

    public function getText(): string
    {
        return $this->text;
    }

    public function getTelegramId(): int
    {
        return $this->telegramId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function toArray(): array
    {
        return [
            'text' => $this->text,
            'telegram_id' => $this->telegramId,
            'name' => $this->name,
        ];
    }
}
