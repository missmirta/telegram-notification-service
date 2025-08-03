<?php

declare(strict_types=1);

namespace App\Http\Controllers\Traits;

use Closure;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;

trait ResponseHelper
{
    protected function responseOk(mixed $data, ?string $message = null): JsonResponse
    {
        return response()->json(
            data: [
                'status'  => 'ok',
                'message' => $message ?? 'Operation Successful',
                'payload' => $data,
            ],
            options: JSON_PRETTY_PRINT,
        );
    }

    protected function responseCreated(mixed $data, ?string $message = null): JsonResponse
    {
        return response()->json(
            data: [
                'status'  => 'ok',
                'message' => $message ?? 'Data created Successfully',
                'payload' => $data,
            ],
            status: 201,
            options: JSON_PRETTY_PRINT,
        );
    }

    protected function responseUpdated(mixed $data, ?string $message = null): JsonResponse
    {
        return $this->responseOk($data, $message ?? 'Data modified successfully');
    }

    protected function responseDeleted($deleted = true, $message = ''): JsonResponse
    {
        return response()->json(
            data: [
                'status'  => 'ok',
                'message' => $message ?: 'Deleted successfully',
                'payload' => $deleted,
            ],
            status: 202,
            options: JSON_PRETTY_PRINT,
        );
    }

    protected function responsePaginate(
        LengthAwarePaginator $paginator,
        ?string $message = null,
        ?Closure $hook = null,
    ): JsonResponse {
        $responseData = [
            'status' => 'ok',
            'message' => $message ?? 'Data loaded successfully',
            'payload' => $paginator->items(),
            'meta_data' => [
                'pagination' => [
                    'total' => $paginator->total(),
                    'per_page' => $paginator->perPage(),
                    'last_page' => $paginator->lastPage(),
                    'current_page' => $paginator->currentPage(),
                    'from' => $paginator->firstItem(),
                    'to' => $paginator->lastItem(),
                ],
            ],
        ];

        if ($hook instanceof Closure) {
            $responseData = $hook($responseData);
        }

        return response()->json(data: $responseData, options: JSON_PRETTY_PRINT);
    }

    protected function responseError(int $code = 500, ?string $message = null): JsonResponse
    {
        return response()->json(
            data: [
                'status' => 'error',
                'code' => $code,
                'message' => $message ?? 'There was some error.',
            ],
            status: $code,
            options: JSON_PRETTY_PRINT,
        );
    }
}
