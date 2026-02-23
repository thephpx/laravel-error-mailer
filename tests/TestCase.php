<?php

namespace Thephpx\LaravelErrorMailer\Tests;

use Orchestra\Testbench\TestCase as BaseTestCase;
use Thephpx\LaravelErrorMailer\ErrorMailerServiceProvider;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            ErrorMailerServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        // Use array cache for tests (no Redis/Memcached needed)
        $app['config']->set('cache.default', 'array');

        // Use log driver for mail so no actual email is sent
        $app['config']->set('mail.default', 'log');

        // Set a test recipient
        $app['config']->set('error-mailer.to', 'admin@example.com');
        $app['config']->set('error-mailer.from', 'errors@example.com');
        $app['config']->set('error-mailer.enabled', true);
        $app['config']->set('error-mailer.throttle_minutes', 0); // disable throttle in tests
    }
}
