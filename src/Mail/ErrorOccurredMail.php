<?php

namespace Thephpx\LaravelErrorMailer\Mail;

use Throwable;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class ErrorOccurredMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $exceptionClass;
    public string $exceptionMessage;
    public string $exceptionFile;
    public int $exceptionLine;
    public string $exceptionTrace;
    public string $appName;
    public string $appEnv;
    public string $appUrl;
    public string $occurredAt;
    public ?array $requestData = null;

    /**
     * Create a new message instance.
     */
    public function __construct(public readonly Throwable $exception)
    {
        $this->appName = config('app.name', 'Laravel');
        $this->appEnv = config('app.env', 'production');
        $this->appUrl = config('app.url', 'http://localhost');
        $this->occurredAt = now()->toDateTimeString();
        $this->exceptionClass = get_class($exception);
        $this->exceptionMessage = $exception->getMessage();
        $this->exceptionFile = $exception->getFile();
        $this->exceptionLine = $exception->getLine();
        $this->exceptionTrace = $exception->getTraceAsString();

        if (config('error-mailer.include_request', true)) {
            $this->requestData = $this->buildRequestData();
        }
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subjectTemplate = config('error-mailer.subject', '[Error] :app_name — :exception_class');

        $subject = Str::of($subjectTemplate)
            ->replace(':app_name', $this->appName)
            ->replace(':exception_class', class_basename($this->exceptionClass))
            ->replace(':app_env', $this->appEnv)
            ->toString();

        return new Envelope(
            from: new Address(
                config('error-mailer.from', config('mail.from.address', 'no-reply@example.com')),
                config('error-mailer.from_name', config('mail.from.name', 'Laravel Error Mailer'))
            ),
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'error-mailer::error-occurred',
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }

    /**
     * Build safe request data (with sensitive keys masked).
     */
    protected function buildRequestData(): array
    {
        try {
            if (!app()->bound('request') || !request()) {
                return [];
            }

            $request = request();
            $sensitiveKeys = config('error-mailer.sensitive_keys', ['password', 'token', 'secret']);

            $input = $request->all();
            foreach ($input as $key => $value) {
                if (in_array(strtolower($key), array_map('strtolower', $sensitiveKeys), true)) {
                    $input[$key] = '***REDACTED***';
                }
            }

            return [
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'ip' => $request->ip(),
                'headers' => $this->filterHeaders($request->headers->all()),
                'input' => $input,
            ];
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Filter out sensitive headers.
     */
    protected function filterHeaders(array $headers): array
    {
        $sensitiveHeaders = ['authorization', 'cookie', 'x-api-key', 'x-auth-token'];
        $filtered = [];

        foreach ($headers as $name => $values) {
            if (in_array(strtolower($name), $sensitiveHeaders, true)) {
                $filtered[$name] = ['***REDACTED***'];
            } else {
                $filtered[$name] = $values;
            }
        }

        return $filtered;
    }
}
