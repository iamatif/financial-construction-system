@extends('emails.layout')

@section('content')
    <h1 style="margin:0 0 16px 0;font-size:22px;color:#2b2c40;font-weight:700;">
        Reset Your Password
    </h1>
    @if($userName)
        <p style="margin:0 0 12px 0;font-size:15px;color:#5a5d6e;line-height:1.6;">Hello {{ $userName }},</p>
    @endif
    <p style="margin:0 0 20px 0;font-size:15px;color:#5a5d6e;line-height:1.6;">
        We received a request to reset the password for your {{ $companyName }} account. Click the button below to choose a new password. This link will expire in <strong>60 minutes</strong>.
    </p>

    <table role="presentation" cellpadding="0" cellspacing="0" align="center" style="margin:0 auto 24px auto;">
        <tr>
            <td align="center" style="background-color:#7367f0;border-radius:8px;">
                <a href="{{ $resetUrl }}" style="display:inline-block;padding:14px 40px;font-size:15px;font-weight:600;color:#ffffff;text-decoration:none;">Reset Password</a>
            </td>
        </tr>
    </table>

    <p style="margin:0 0 12px 0;font-size:14px;color:#8b8fa3;line-height:1.6;">
        If the button does not work, copy and paste this link into your browser:
    </p>
    <p style="margin:0 0 20px 0;font-size:13px;color:#696cff;word-break:break-all;line-height:1.5;">
        {{ $resetUrl }}
    </p>
    <p style="margin:0 0 24px 0;font-size:14px;color:#8b8fa3;line-height:1.6;">
        If you did not request a password reset, you can safely ignore this email.
    </p>
    <p style="margin:0 0 12px 0;font-size:13px;color:#8b8fa3;">&mdash; {{ $companyName }} Team</p>
@endsection
