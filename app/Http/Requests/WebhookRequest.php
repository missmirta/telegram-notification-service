<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Repositories\User\Params\WebhookParams;
use OpenApi\Attributes as OA;
use Illuminate\Foundation\Http\FormRequest;

#[OA\Schema(
    title: 'WebhookRequest',
    required: ['message'],
    properties: [
        new OA\Property(
            property: 'message',
            required: ['text', 'from'],
            properties: [
                new OA\Property(property: 'text', type: 'string'),
                new OA\Property(
                    property: 'from',
                    required: ['id', 'first_name'],
                    properties: [
                        new OA\Property(property: 'id', type: 'string'),
                        new OA\Property(property: 'first_name', type: 'string'),
                    ],
                    type: 'object'
                ),
            ],
            type: 'object'
        )
    ],
    type: 'object'
)]
class WebhookRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'message' => ['required']
        ];
    }

    public function getParams(): WebhookParams
    {
        $message = $this->input('message');

        return WebhookParams::make(
            text: $message['text'],
            telegramId: $message['from']['id'],
            name: $message['from']['first_name'],
        );
    }
}
