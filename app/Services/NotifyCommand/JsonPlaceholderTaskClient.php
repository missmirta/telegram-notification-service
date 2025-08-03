<?php

declare(strict_types=1);

namespace App\Services\NotifyCommand;

use App\Services\NotifyCommand\Contracts\TaskClientInterface;
use App\Services\Params\TaskDTO;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class JsonPlaceholderTaskClient implements TaskClientInterface
{
    /**
     * Fetch data with Cache for performance
     *
     * @param array $userIds
     * @return Collection
     */
    public function fetchUncompleted(array $userIds): Collection
    {
        return Cache::remember('json_tasks', now()->addMinutes(10), function () {
            try {
                $response = Http::retry(3, 100)
                    ->timeout(5)
                    ->get('https://jsonplaceholder.typicode.com/todos');

                if ($response->failed()) {
                    Log::warning('Failed to fetch tasks', [
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ]);
                    return collect();
                }

                return collect($response->json())
                    ->map(fn($item) => TaskDTO::fromArray($item));
            } catch (\Throwable $e) {
                Log::error('Error during task fetch', ['error' => $e->getMessage()]);
                return collect();
            }
        })->filter(function (TaskDTO $task) use ($userIds) {
            return !$task->completed && in_array($task->userId, $userIds);
        });
    }
}
