<?php

namespace Thephpx\LaravelErrorMailer\Listeners;

use Throwable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Thephpx\LaravelErrorMailer\Mail\ErrorOccurredMail;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class ExceptionListener
{
    /**
     * Handle the exception — decide whether to send an email and do so.
     */
    public function handle(Throwable $exception): void
    {
        try {
            if (!$this->shouldReport($exception)) {
                return;
            }

            if ($this->isThrottled($exception)) {
                return;
            }

            $to = config('error-mailer.to');

            if (empty($to)) {
                Log::warning('[LaravelErrorMailer] ERROR_MAILER_TO is not set. Skipping error email.');
                return;
            }

            Mail::to($to, config('error-mailer.to_name'))
                ->send(new ErrorOccurredMail($exception));

        } catch (Throwable $mailException) {
            // Never let the mailer itself crash the application
            Log::error('[LaravelErrorMailer] Failed to send error email: ' . $mailException->getMessage());
        }
    }

    /**
     * Determine if this exception should trigger an email.
     */
    protected function shouldReport(Throwable $exception): bool
    {
        if (!config('error-mailer.enabled', true)) {
            return false;
        }

        // Check ignored exception classes
        $ignoredClasses = config('error-mailer.ignored_exceptions', []);
        foreach ($ignoredClasses as $ignoredClass) {
            if ($exception instanceof $ignoredClass) {
                return false;
            }
        }

        // Check HTTP status codes
        $allowedCodes = config('error-mailer.http_status_codes', [500, 502, 503, 504]);

        // If the list is empty, report ALL exceptions
        if (empty($allowedCodes)) {
            return true;
        }

        $statusCode = $this->getStatusCode($exception);

        return in_array($statusCode, $allowedCodes, true);
    }

    /**
     * Get the HTTP status code for the exception.
     * Non-HTTP exceptions are treated as 500.
     */
    protected function getStatusCode(Throwable $exception): int
    {
        if ($exception instanceof HttpExceptionInterface) {
            return $exception->getStatusCode();
        }

        return 500;
    }

    /**
     * Check if this exception has been reported recently (throttle).
     */
    protected function isThrottled(Throwable $exception): bool
    {
        $throttleMinutes = (int) config('error-mailer.throttle_minutes', 5);

        if ($throttleMinutes <= 0) {
            return false;
        }

        try {
            $cacheKey = 'error_mailer_throttle_' . md5(get_class($exception) . $exception->getMessage());

            if (Cache::has($cacheKey)) {
                return true;
            }

            Cache::put($cacheKey, true, now()->addMinutes($throttleMinutes));
        } catch (Throwable $e) {
            // If cache fails, don't throttle — just send the email
            return false;
        }

        return false;
    }
}
