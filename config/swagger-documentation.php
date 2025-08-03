<?php

return [
    'api' => [
        'title' => 'API Documentation',
    ],

    'routes' => [
        'docs' => 'docs',
        'api' => 'api/documentation',
    ],

    'paths' => [
        'docs_json' => 'api-docs.json',
        'docs_yaml' => 'api-docs.yaml',
        'format_to_use_for_docs' => env('L5_FORMAT_TO_USE_FOR_DOCS', 'json'),
        'swagger_ui_assets_path' => env('L5_SWAGGER_UI_ASSETS_PATH', 'vendor/swagger-api/swagger-ui/dist/'),
        'annotations' => [
            base_path('app'),
        ],
    ],
];
