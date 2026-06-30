<?php

namespace LogNest\Laravel;

use Illuminate\Support\ServiceProvider;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Event;
use Illuminate\Http\Client\Events\ResponseReceived;
use Illuminate\Http\Client\Events\ConnectionFailed;
use LogNest\Laravel\Logging\LogNestHandler;
use LogNest\Laravel\Middleware\LogNestMiddleware;
use LogNest\Laravel\Listeners\LogNestHttpClientListener;

class LogNestServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Merge package configuration
        $this->mergeConfigFrom(
            __DIR__ . '/../config/lognest.php', 'lognest'
        );

        // Register LogNestClient as a singleton
        $this->app->singleton(LogNestClient::class, function ($app) {
            $config = $app['config']['lognest'];
            return new LogNestClient(
                $config['api_url'] ?? 'http://localhost:8000',
                $config['api_key'] ?? '',
                $config['environment'] ?? 'local'
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Publish configuration file in Console CLI mode
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/lognest.php' => config_path('lognest.php'),
            ], 'lognest-config');
        }

        // Register global middleware for incoming requests automatically
        if (config('lognest.auto_instrument.incoming', true) && !$this->app->runningInConsole()) {
            $kernel = $this->app->make(Kernel::class);
            $kernel->pushMiddleware(LogNestMiddleware::class);
        }

        // Register custom logging driver for Laravel Log facade
        Log::extend('lognest', function ($app, array $config) {
            $client = $app->make(LogNestClient::class);
            $handler = new LogNestHandler(
                $client,
                $config['level'] ?? \Monolog\Level::Debug
            );

            return new \Monolog\Logger('lognest', [$handler]);
        });

        // Register outgoing HTTP client event listeners
        if (config('lognest.auto_instrument.outgoing', true)) {
            Event::listen(ResponseReceived::class, [LogNestHttpClientListener::class, 'handleResponseReceived']);
            Event::listen(ConnectionFailed::class, [LogNestHttpClientListener::class, 'handleConnectionFailed']);
        }
    }
}
