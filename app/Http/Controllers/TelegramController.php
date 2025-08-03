<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\WebhookRequest;
use App\Services\Webhooks\Contracts\WebhookRequestServiceInterface;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OAA;
use Symfony\Component\HttpFoundation\Response;

class TelegramController extends Controller
{
    public function __construct(private readonly WebhookRequestServiceInterface $requestService)
    {
    }

    #[
        OAA\Post(
            path: '/api/telegram/webhook',
            summary: 'Webhook for telegram bot',
            tags: ['Webhooks'],
        ),
        OAA\RequestBody(
            content: new OAA\JsonContent(ref: '#/components/schemas/WebhookRequest'),
        ),
        OAA\Response(
            response: Response::HTTP_OK,
            description: 'Successful operation',
            content: new OAA\JsonContent(
                properties: [
                    new OAA\Property(
                        property: 'status',
                        type: 'string',
                    ),
                    new OAA\Property(
                        property: 'message',
                        type: 'string',
                    ),
                ],
            ),
        ),
    ]
    public function webhook(WebhookRequest $request): JsonResponse
    {
        return $this->responseOk($this->requestService->handleWebhook($request));
    }
}
