@extends('emails.layout')

@section('content')
    <h1 style="margin:0 0 16px 0;font-size:22px;color:#2b2c40;font-weight:700;">
        Secure Login
    </h1>
    @if($userName)
        <p style="margin:0 0 12px 0;font-size:15px;color:#5a5d6e;line-height:1.6;">Hello {{ $userName }},</p>
    @endif
    <p style="margin:0 0 20px 0;font-size:15px;color:#5a5d6e;line-height:1.6;">
        Use the verification code below to complete your sign-in to {{ $companyName }}. This code is valid for a short time only.
    </p>

    <table role="presentation" cellpadding="0" cellspacing="0" align="center" style="margin:0 auto 24px auto;">
        <tr>
            <td align="center" style="background-color:#f1f2fc;border:1px solid #dcddfa;border-radius:10px;padding:18px 36px;">
                <span style="font-size:36px;font-weight:800;letter-spacing:10px;color:#696cff;font-family:Consolas, Menlo, monospace;">{{ $otp }}</span>
            </td>
        </tr>
    </table>

    <p style="margin:0 0 24px 0;font-size:14px;color:#8b8fa3;line-height:1.6;">
        If you did not attempt to log in, please ignore this email and consider changing your password.
    </p>
    <p style="margin:0 0 12px 0;font-size:13px;color:#8b8fa3;">&mdash; {{ $companyName }} Team</p>
@endsection
