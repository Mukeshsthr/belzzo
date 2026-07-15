<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>We Received Your Inquiry - {{ config('app.name') }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f4f8;font-family:'Segoe UI',Arial,sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f4f8;padding:30px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08);">

                    {{-- Header --}}
                    <tr>
                        <td style="background:linear-gradient(135deg,#ff5c9f 0%,#ff8cc8 100%);padding:40px;text-align:center;">
                            <img src="https://belzzo.com/BetaVersion1/resources/assets/upload/logo_img/388_20260516101627.png"
                                 alt="{{ config('app.name') }}"
                                 style="max-height:50px;max-width:160px;object-fit:contain;filter:brightness(0) invert(1);"
                                 onerror="this.style.display='none'">
                            {{-- <div style="width:64px;height:64px;background:rgba(255,255,255,0.25);border-radius:50%;margin:20px auto 10px;display:flex;align-items:center;justify-content:center;">
                                <span style="font-size:30px;line-height:64px;display:block;text-align:center;">&#10003;</span>
                            </div> --}}
                            <h1 style="color:#ffffff;margin:8px 0 0;font-size:24px;font-weight:700;letter-spacing:0.5px;">
                                Thank You, {{ $inquiry->name }}!
                            </h1>
                            <p style="color:rgba(255,255,255,0.9);margin:8px 0 0;font-size:15px;">
                                We've received your inquiry.
                            </p>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding:40px;">

                            <p style="margin:0 0 20px;color:#555;font-size:15px;line-height:1.8;text-align:center;">
                                Our support team has received your message and will get back to you
                                within <strong style="color:#ff5c9f;">24–48 business hours</strong>.
                                We appreciate you reaching out to us!
                            </p>

                            {{-- Divider --}}
                            <hr style="border:none;border-top:1px solid #ebebf0;margin:28px 0;">

                            <p style="margin:0 0 16px;color:#333;font-size:14px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;">
                                Your Inquiry Summary
                            </p>

                            {{-- Details Card --}}
                            <table width="100%" cellpadding="0" cellspacing="0"
                                   style="background:#f9f9fb;border:1px solid #ebebf0;border-radius:10px;overflow:hidden;margin-bottom:28px;">
                                <tr>
                                    <td style="padding:16px 22px;border-bottom:1px solid #ebebf0;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="80" style="color:#999;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">Name</td>
                                                <td style="color:#333;font-size:14px;font-weight:600;">{{ $inquiry->name }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:16px 22px;border-bottom:1px solid #ebebf0;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="80" style="color:#999;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">Email</td>
                                                <td style="color:#333;font-size:14px;">{{ $inquiry->email }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:16px 22px;border-bottom:1px solid #ebebf0;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="80" style="color:#999;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">Phone</td>
                                                <td style="color:#333;font-size:14px;">{{ $inquiry->phone }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:16px 22px;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="80" style="color:#999;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;vertical-align:top;padding-top:2px;">Message</td>
                                                <td style="color:#555;font-size:14px;line-height:1.7;">{{ $inquiry->message }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            {{-- Visit Website Button --}}
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:28px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ config('app.url') }}"
                                           style="display:inline-block;background:linear-gradient(135deg,#ff5c9f,#ff8cc8);color:#ffffff;text-decoration:none;font-size:15px;font-weight:700;padding:14px 40px;border-radius:50px;letter-spacing:0.5px;">
                                            Visit Our Website
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0;color:#888;font-size:13px;text-align:center;line-height:1.6;">
                                If you have any urgent queries, feel free to call us at<br>
                                <a href="tel:9909777951" style="color:#ff5c9f;text-decoration:none;font-weight:600;">9909777951</a>
                            </p>

                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background:linear-gradient(135deg,#ff5c9f 0%,#ff8cc8 100%);padding:24px 40px;text-align:center;">
                            <p style="margin:0 0 6px;color:rgba(255,255,255,0.9);font-size:13px;font-weight:600;">
                                Thank you for reaching out to {{ config('app.name') }}!
                            </p>
                            <p style="margin:0;color:rgba(255,255,255,0.7);font-size:11px;">
                                &copy; {{ date('Y') }} {{ config('app.name') }}. All Rights Reserved.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>
