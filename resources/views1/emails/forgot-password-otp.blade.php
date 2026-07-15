<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset OTP - {{ config('app.name') }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f4f8;font-family:'Segoe UI',Arial,sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f4f8;padding:30px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08);">

                    {{-- Header --}}
                    <tr>
                        <td style="background:linear-gradient(135deg,#ff5c9f 0%,#ff8cc8 100%);padding:40px;text-align:center;">
                            <h1 style="color:#ffffff;margin:16px 0 0;font-size:24px;font-weight:700;letter-spacing:0.5px;">
                                Password Reset Request
                            </h1>
                            <p style="color:rgba(255,255,255,0.9);margin:8px 0 0;font-size:15px;">
                                Hi {{ $userName }}, use the OTP below to reset your password.
                            </p>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding:40px;text-align:center;">

                            <p style="margin:0 0 24px;color:#555;font-size:15px;line-height:1.8;">
                                We received a request to reset your <strong>{{ config('app.name') }}</strong> account password.
                                Use the OTP below to complete the process. This OTP is valid for <strong>10 minutes</strong>.
                            </p>

                            {{-- OTP Box --}}
                            <div style="display:inline-block;background:#fff5f9;border:2px dashed #ff5c9f;border-radius:12px;padding:24px 48px;margin:8px 0 32px;">
                                <p style="margin:0 0 6px;color:#ff5c9f;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:2px;">
                                    Your OTP Code
                                </p>
                                <p style="margin:0;color:#222;font-size:42px;font-weight:800;letter-spacing:12px;">
                                    {{ $otp }}
                                </p>
                            </div>

                            <hr style="border:none;border-top:1px solid #ebebf0;margin:28px 0;">

                            <p style="margin:0;color:#888;font-size:13px;line-height:1.7;">
                                If you did not request a password reset, please ignore this email.<br>
                                Your password will remain unchanged.
                            </p>

                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background:#f9f9fc;padding:24px 40px;text-align:center;border-top:1px solid #ebebf0;">
                            <p style="margin:0;color:#aaa;font-size:12px;">
                                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>
