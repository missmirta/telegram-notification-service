<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class SwaggerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton('swagger-custom-config', function () {
            return require config_path('swagger-documentation.php');
        });

        config(['l5-swagger.documentations.default' => require config_path('swagger-documentation.php')]);
    }
}
