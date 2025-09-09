<?php

namespace App\Providers;

use Dropsolid\Langfuse\Langfuse;
use Illuminate\Support\ServiceProvider;

class LangfuseServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(Langfuse::class, function ($app) {
            $config = config('services.langfuse');

            return new Langfuse([
                'publicKey' => $config['public_key'],
                'secretKey' => $config['secret_key'],
                'baseUrl' => $config['host'],
                'release' => $config['release'],
                'debug' => $config['debug'],
            ]);
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
