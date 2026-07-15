<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Inquiry - {{ config('app.name') }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f4f8;font-family:'Segoe UI',Arial,sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f4f8;padding:30px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08);">

                    {{-- Header --}}
                    <tr>
                        <td style="background:linear-gradient(135deg,#ff5c9f 0%,#ff8cc8 100%);padding:32px 40px;text-align:center;">
                            <img src="https://belzzo.com/BetaVersion1/resources/assets/upload/logo_img/388_20260516101627.png"
                                 alt="{{ config('app.name') }}"
                                 style="max-height:50px;max-width:160px;object-fit:contain;filter:brightness(0) invert(1);"
                                 onerror="this.style.display='none'">
                            <h1 style="color:#ffffff;margin:12px 0 0;font-size:22px;font-weight:700;letter-spacing:1px;">
                                NEW INQUIRY RECEIVED
                            </h1>
                        </td>
                    </tr>

                    {{-- Alert Banner --}}
                    <tr>
                        <td style="background:#fff5f9;border-bottom:3px solid #ff5c9f;padding:16px 40px;text-align:center;">
                            <p style="margin:0;color:#ff5c9f;font-size:14px;font-weight:600;">
                                &#128276; A customer has submitted a contact inquiry on your website.
                            </p>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding:36px 40px;">

                            <p style="margin:0 0 24px;color:#555;font-size:15px;line-height:1.6;">
                                Hello Admin,<br><br>
                                You have received a new contact inquiry from <strong style="color:#333;">{{ $inquiry->name }}</strong>.
                                Please review the details below and respond at your earliest convenience.
                            </p>

                            {{-- Details Card --}}
                            <table width="100%" cellpadding="0" cellspacing="0"
                                   style="background:#f9f9fb;border:1px solid #ebebf0;border-radius:10px;overflow:hidden;margin-bottom:28px;">
                                <tr>
                                    <td style="padding:18px 24px;border-bottom:1px solid #ebebf0;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="100" style="color:#999;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;padding-right:12px;">Name</td>
                                                <td style="color:#222;font-size:15px;font-weight:600;">{{ $inquiry->name }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:18px 24px;border-bottom:1px solid #ebebf0;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="100" style="color:#999;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;padding-right:12px;">Email</td>
                                                <td style="color:#222;font-size:15px;">
                                                    <a href="mailto:{{ $inquiry->email }}" style="color:#ff5c9f;text-decoration:none;">{{ $inquiry->email }}</a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:18px 24px;border-bottom:1px solid #ebebf0;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="100" style="color:#999;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;padding-right:12px;">Phone</td>
                                                <td style="color:#222;font-size:15px;">
                                                    <a href="tel:{{ $inquiry->phone }}" style="color:#ff5c9f;text-decoration:none;">{{ $inquiry->phone }}</a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:18px 24px;border-bottom:1px solid #ebebf0;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="100" style="color:#999;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;padding-right:12px;vertical-align:top;padding-top:3px;">Message</td>
                                                <td style="color:#444;font-size:15px;line-height:1.7;">{{ $inquiry->message }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:14px 24px;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="100" style="color:#999;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;padding-right:12px;">Received</td>
                                                <td style="color:#888;font-size:13px;">{{ $inquiry->created_at->format('d M Y, h:i A') }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            {{-- Reply Button --}}
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="center">
                                        <a href="mailto:{{ $inquiry->email }}?subject=Re: Your Inquiry - {{ config('app.name') }}"
                                           style="display:inline-block;background:linear-gradient(135deg,#ff5c9f,#ff8cc8);color:#ffffff;text-decoration:none;font-size:15px;font-weight:700;padding:14px 40px;border-radius:50px;letter-spacing:0.5px;">
                                            Reply to Customer
                                        </a>
                                    </td>
                                </tr>
                            </table>

                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background:#f9f9fb;border-top:1px solid #ebebf0;padding:24px 40px;text-align:center;">
                            <p style="margin:0 0 6px;color:#999;font-size:12px;">
                                This is an automated notification from your website contact form.
                            </p>
                            <p style="margin:0;color:#bbb;font-size:11px;">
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
