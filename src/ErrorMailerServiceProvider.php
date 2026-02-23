<?php

namespace Thephpx\LaravelErrorMailer;

use Illuminate\Support\ServiceProvider;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Thephpx\LaravelErrorMailer\Listeners\ExceptionListener;

class ErrorMailerServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     */
    public function boot(): void
    {
        // Publish config
        $this->publishes([
            __DIR__ . '/../config/error-mailer.php' => config_path('error-mailer.php'),
        ], 'error-mailer-config');

        // Publish views
        $this->publishes([
            __DIR__ . '/../resources/views' => resource_path('views/vendor/error-mailer'),
        ], 'error-mailer-views');

        // Load package views
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'error-mailer');

        // Register the exception reporting callback
        $this->registerExceptionListener();
    }

    /**
     * Register the application services.
     */
    public function register(): void
    {
        // Merge default config
        $this->mergeConfigFrom(
            __DIR__ . '/../config/error-mailer.php',
            'error-mailer'
        );
    }

    /**
     * Register the exception listener using Laravel's reportable callback.
     */
    protected function registerExceptionListener(): void
    {
        $handler = $this->app->make(ExceptionHandler::class);

        if (method_exists($handler, 'reportable')) {
            // Register our email callback alongside Laravel's default logger.
            // Not calling ->stop() ensures the default log channel still records the error.
            $handler->reportable(function (\Throwable $e) {
                /** @var ExceptionListener $listener */
                $listener = $this->app->make(ExceptionListener::class);
                $listener->handle($e);
            });
        }
    }
}
