{{--
    An email with one button, such as "Verify email". Looks like the login card.
    Email apps ignore most modern CSS, so this uses tables and inline styles, with the colours from
    resources/css/app.css. The logo is a PNG because many email apps don't show SVG.
--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>{{ $subject }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f6f8f7;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" bgcolor="#f6f8f7" style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #192522;">
    <tr>
        <td align="center" style="padding: 40px 16px;">
            <a href="{{ config('app.url') }}" style="display: inline-block; color: #192522; font-size: 18px; line-height: 24px; font-weight: 600; text-decoration: none;">
                <img src="{{ asset('images/logo-email.png') }}" width="136" height="24" alt="rookology" style="display: block; border: 0;">
            </a>

            <table role="presentation" width="440" cellpadding="0" cellspacing="0" bgcolor="#ffffff" style="width: 100%; max-width: 440px; margin-top: 24px; border: 1px solid #e3e8e5; border-radius: 12px; border-collapse: separate;">
                <tr>
                    <td align="center" style="padding: 40px 32px; text-align: center;">
                        <h1 style="margin: 0; font-size: 22px; line-height: 28px; font-weight: 600; overflow-wrap: anywhere;">{{ $greeting }}</h1>

                        @foreach ($introLines as $line)
                            <p style="margin: 12px 0 0; font-size: 16px; line-height: 25px; color: #66736e;">{{ $line }}</p>
                        @endforeach

                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top: 28px;">
                            <tr>
                                <td align="center" bgcolor="#1b6b5c" style="border-radius: 8px; text-align: center;">
                                    <a href="{{ $actionUrl }}" style="display: block; padding: 12px; font-size: 16px; line-height: 20px; font-weight: 600; color: #ffffff; text-decoration: none;">{{ $actionText }}</a>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            <table role="presentation" width="440" cellpadding="0" cellspacing="0" style="width: 100%; max-width: 440px;">
                <tr>
                    <td align="center" style="padding: 24px 16px 0; text-align: center;">
                        @foreach ($outroLines as $line)
                            <p style="margin: 0; font-size: 13px; line-height: 20px; color: #66736e;">{{ $line }}</p>
                        @endforeach
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
