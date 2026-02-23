<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Error Notification – {{ $appName }}</title>
    <style>
        /* Reset */
        body,
        table,
        td,
        a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }

        table,
        td {
            mso-table-lspace: 0;
            mso-table-rspace: 0;
        }

        img {
            -ms-interpolation-mode: bicubic;
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }

        body {
            margin: 0 !important;
            padding: 0 !important;
            background-color: #0f1117;
        }
    </style>
</head>

<body style="margin: 0; padding: 0; background-color: #0f1117; font-family: 'Segoe UI', Arial, sans-serif;">

    <!-- Wrapper -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
        style="background-color: #0f1117; padding: 32px 16px;">
        <tr>
            <td align="center">
                <!-- Card -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                    style="max-width: 680px; background-color: #1a1d27; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 32px rgba(0,0,0,0.5);">

                    <!-- Header banner -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #c0392b 0%, #8e1a0e 100%); padding: 28px 32px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td>
                                        <p
                                            style="margin: 0 0 4px 0; font-size: 12px; color: rgba(255,255,255,0.65); letter-spacing: 2px; text-transform: uppercase;">
                                            {{ strtoupper($appEnv) }} · {{ $appName }}</p>
                                        <h1
                                            style="margin: 0; font-size: 22px; font-weight: 700; color: #ffffff; line-height: 1.3;">
                                            🚨 Server Error Detected
                                        </h1>
                                        <p style="margin: 8px 0 0 0; font-size: 13px; color: rgba(255,255,255,0.75);">
                                            {{ $occurredAt }}</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 28px 32px;">

                            <!-- Exception summary -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="background-color: #212435; border-radius: 8px; margin-bottom: 24px; overflow: hidden; border-left: 4px solid #e74c3c;">
                                <tr>
                                    <td style="padding: 20px 22px;">
                                        <p
                                            style="margin: 0 0 4px 0; font-size: 11px; color: #7b8299; letter-spacing: 1.5px; text-transform: uppercase;">
                                            Exception</p>
                                        <p
                                            style="margin: 0 0 14px 0; font-size: 16px; font-weight: 700; color: #f07070; word-break: break-all;">
                                            {{ $exceptionClass }}</p>

                                        <p
                                            style="margin: 0 0 4px 0; font-size: 11px; color: #7b8299; letter-spacing: 1.5px; text-transform: uppercase;">
                                            Message</p>
                                        <p
                                            style="margin: 0 0 14px 0; font-size: 14px; color: #d0d4e8; line-height: 1.6;">
                                            {{ $exceptionMessage ?: '(no message)' }}</p>

                                        <p
                                            style="margin: 0 0 4px 0; font-size: 11px; color: #7b8299; letter-spacing: 1.5px; text-transform: uppercase;">
                                            Location</p>
                                        <p
                                            style="margin: 0; font-size: 13px; color: #8fb0e0; font-family: 'Courier New', monospace; word-break: break-all;">
                                            {{ $exceptionFile }}<strong style="color: #f0c060;"> :
                                                {{ $exceptionLine }}</strong>
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <!-- Stack Trace -->
                            <p
                                style="margin: 0 0 8px 0; font-size: 13px; font-weight: 600; color: #9aa3c0; letter-spacing: 1px; text-transform: uppercase;">
                                Stack Trace</p>
                            <div
                                style="background-color: #0d0f18; border-radius: 8px; padding: 18px 20px; margin-bottom: 24px; overflow-x: auto;">
                                <pre
                                    style="margin: 0; font-size: 12px; line-height: 1.7; color: #8be0a4; font-family: 'Courier New', Courier, monospace; white-space: pre-wrap; word-break: break-all;">{{ $exceptionTrace }}</pre>
                            </div>

                            @if (!empty($requestData))
                                <!-- Request Details -->
                                <p
                                    style="margin: 0 0 8px 0; font-size: 13px; font-weight: 600; color: #9aa3c0; letter-spacing: 1px; text-transform: uppercase;">
                                    Request Details</p>
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                    style="background-color: #212435; border-radius: 8px; margin-bottom: 24px; overflow: hidden;">
                                    <tr>
                                        <td style="padding: 20px 22px;">
                                            <!-- Method + URL -->
                                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                                style="margin-bottom: 16px;">
                                                <tr>
                                                    <td style="width: 70px; vertical-align: top;">
                                                        <span
                                                            style="display: inline-block; background-color: #2980b9; color: #ffffff; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 4px; font-family: monospace;">{{ $requestData['method'] ?? 'GET' }}</span>
                                                    </td>
                                                    <td style="vertical-align: top;">
                                                        <code
                                                            style="font-size: 13px; color: #8fb0e0; word-break: break-all;">{{ $requestData['url'] ?? '' }}</code>
                                                    </td>
                                                </tr>
                                            </table>

                                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                                <tr>
                                                    <td
                                                        style="padding-right: 8px; font-size: 12px; color: #7b8299; white-space: nowrap; vertical-align: top; padding-bottom: 8px;">
                                                        IP Address</td>
                                                    <td style="font-size: 12px; color: #d0d4e8; padding-bottom: 8px;">
                                                        {{ $requestData['ip'] ?? '—' }}</td>
                                                </tr>
                                            </table>

                                            @if (!empty($requestData['input']))
                                                <p
                                                    style="margin: 12px 0 6px 0; font-size: 11px; color: #7b8299; letter-spacing: 1.2px; text-transform: uppercase;">
                                                    Input</p>
                                                <div style="background-color: #0d0f18; border-radius: 6px; padding: 12px 14px;">
                                                    <pre
                                                        style="margin: 0; font-size: 11px; line-height: 1.7; color: #c9d1e8; font-family: 'Courier New', Courier, monospace; white-space: pre-wrap; word-break: break-all;">{{ json_encode($requestData['input'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
                                                </div>
                                            @endif

                                            @if (!empty($requestData['headers']))
                                                <p
                                                    style="margin: 12px 0 6px 0; font-size: 11px; color: #7b8299; letter-spacing: 1.2px; text-transform: uppercase;">
                                                    Headers</p>
                                                <div style="background-color: #0d0f18; border-radius: 6px; padding: 12px 14px;">
                                                    <pre
                                                        style="margin: 0; font-size: 11px; line-height: 1.7; color: #c9d1e8; font-family: 'Courier New', Courier, monospace; white-space: pre-wrap; word-break: break-all;">{{ json_encode($requestData['headers'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            @endif

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #13151f; padding: 18px 32px; border-top: 1px solid #2a2d3e;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td>
                                        <p style="margin: 0; font-size: 12px; color: #4a5070; line-height: 1.6;">
                                            This email was automatically generated by <strong
                                                style="color: #6a7090;">Laravel Error Mailer</strong>.<br />
                                            Application: <strong style="color: #6a7090;">{{ $appName }}</strong> ·
                                            Environment: <strong style="color: #6a7090;">{{ $appEnv }}</strong><br />
                                            To stop receiving these emails, set <code
                                                style="font-size: 11px; background: #1a1d27; padding: 1px 5px; border-radius: 3px; color: #8fb0e0;">ERROR_MAILER_ENABLED=false</code>
                                            in your .env file.
                                        </p>
                                    </td>
                                    <td align="right" style="white-space: nowrap; padding-left: 16px;">
                                        <a href="{{ $appUrl }}"
                                            style="font-size: 12px; color: #4a5070; text-decoration: none;">{{ parse_url($appUrl, PHP_URL_HOST) }}</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>

</html>