<?php

declare(strict_types=1);

namespace App\Services\Params;

use Illuminate\Contracts\Support\Arrayable;

class TaskDTO implements Arrayable
{
    public function __construct(
        public int $id,
        public int $userId,
        public string $title,
        public bool $completed,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            $data['id'],
            $data['userId'],
            $data['title'],
            $data['completed'],
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'userId' => $this->userId,
            'title' => $this->title,
            'completed' => $this->completed
        ];
    }
}
