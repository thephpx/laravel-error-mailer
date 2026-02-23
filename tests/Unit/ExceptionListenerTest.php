<?php

namespace Thephpx\LaravelErrorMailer\Tests\Unit;

use Thephpx\LaravelErrorMailer\Listeners\ExceptionListener;
use Thephpx\LaravelErrorMailer\Mail\ErrorOccurredMail;
use Thephpx\LaravelErrorMailer\Tests\TestCase;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class ExceptionListenerTest extends TestCase
{
    #[Test]
    public function it_sends_an_email_for_a_plain_runtime_exception(): void
    {
        Mail::fake();

        $listener = $this->app->make(ExceptionListener::class);
        $listener->handle(new RuntimeException('Something went wrong'));

        Mail::assertSent(ErrorOccurredMail::class, function ($mail) {
            return $mail->hasTo('admin@example.com');
        });
    }

    #[Test]
    public function it_does_not_send_email_when_disabled(): void
    {
        Mail::fake();

        config(['error-mailer.enabled' => false]);

        $listener = $this->app->make(ExceptionListener::class);
        $listener->handle(new RuntimeException('Should not be emailed'));

        Mail::assertNotSent(ErrorOccurredMail::class);
    }

    #[Test]
    public function it_does_not_send_email_when_to_address_is_missing(): void
    {
        Mail::fake();

        config(['error-mailer.to' => null]);

        $listener = $this->app->make(ExceptionListener::class);
        $listener->handle(new RuntimeException('No recipient configured'));

        Mail::assertNotSent(ErrorOccurredMail::class);
    }

    #[Test]
    public function it_does_not_send_email_for_ignored_exception_classes(): void
    {
        Mail::fake();

        config(['error-mailer.ignored_exceptions' => [RuntimeException::class]]);

        $listener = $this->app->make(ExceptionListener::class);
        $listener->handle(new RuntimeException('This is ignored'));

        Mail::assertNotSent(ErrorOccurredMail::class);
    }

    #[Test]
    public function it_does_not_send_email_for_404_when_only_500_is_configured(): void
    {
        Mail::fake();

        config(['error-mailer.http_status_codes' => [500]]);

        $listener = $this->app->make(ExceptionListener::class);
        $listener->handle(new NotFoundHttpException('Page not found'));

        Mail::assertNotSent(ErrorOccurredMail::class);
    }

    #[Test]
    public function it_sends_email_for_500_http_exception(): void
    {
        Mail::fake();

        config(['error-mailer.http_status_codes' => [500]]);

        $listener = $this->app->make(ExceptionListener::class);
        $listener->handle(new HttpException(500, 'Internal server error'));

        Mail::assertSent(ErrorOccurredMail::class);
    }

    #[Test]
    public function it_sends_email_for_all_exceptions_when_status_codes_list_is_empty(): void
    {
        Mail::fake();

        // Empty = capture all
        config(['error-mailer.http_status_codes' => []]);

        $listener = $this->app->make(ExceptionListener::class);
        $listener->handle(new NotFoundHttpException('404'));
        $listener->handle(new RuntimeException('500-ish'));

        Mail::assertSent(ErrorOccurredMail::class, 2);
    }

    #[Test]
    public function it_throttles_repeated_identical_exceptions(): void
    {
        Mail::fake();

        // Enable throttle
        config(['error-mailer.throttle_minutes' => 60]);

        $listener = $this->app->make(ExceptionListener::class);
        $exception = new RuntimeException('Duplicate error');

        $listener->handle($exception);
        $listener->handle($exception); // should be throttled

        Mail::assertSent(ErrorOccurredMail::class, 1);
    }
}
