<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $companyName }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f5f9;font-family:Segoe UI, Arial, Helvetica, sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f5f9;padding:40px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;">
                    <tr>
                        <td align="center" style="padding-bottom:24px;">
                            <span style="font-size:24px;font-weight:700;color:#2b2c40;letter-spacing:.5px;">{{ $companyName }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,.06);border:1px solid #e7e9f0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="height:6px;background:linear-gradient(90deg,#696cff 0%,#7367f0 100%);"></td>
                                </tr>
                                <tr>
                                    <td style="padding:36px 36px 12px 36px;">
                                        @yield('content')
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:24px 36px 28px 36px;border-top:1px solid #eef0f6;background-color:#fafbfe;">
                                        <p style="margin:0 0 6px 0;font-size:12px;line-height:1.6;color:#8b8fa3;">
                                            This is an automated email from {{ $companyName }}. If you did not request this, please contact your administrator.
                                        </p>
                                        <p style="margin:0;font-size:12px;color:#8b8fa3;">&copy; {{ date('Y') }} {{ $companyName }}. All rights reserved.</p>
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
