@extends('email.layout')
@section('title','Email Verification')
@section('content')

<tr>
    <td style="padding:40px 40px 10px 40px; text-align:center;">
        <h1 style="margin:0; font-size:26px; color:#111827;">Verify Your Email</h1>
    </td>
</tr>

<tr>
    <td style="padding:0 40px 20px 40px; font-size:16px; color:#4b5563; text-align:center; line-height:1.6;">
        <p style="margin:0;">
            Thanks for signing up! Please confirm your email address by clicking the button below.
        </p>
    </td>
</tr>

<tr>
    <td style="text-align:center; padding:20px 40px 40px 40px;">
        <a href="https://yourdomain.com/verify-email" style="background:linear-gradient(90deg, #75d5fd, #3b82f6); color:#ffffff; text-decoration:none; padding:14px 32px; border-radius:8px; font-weight:600; font-size:16px; display:inline-block;">
            Verify Email
        </a>
    </td>
</tr>@endsection
