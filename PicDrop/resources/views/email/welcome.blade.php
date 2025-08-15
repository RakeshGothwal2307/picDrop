@extends('email.layout')
@section('title','Welcome')
@section('content')

<tr>
    <td style="padding:40px 40px 10px 40px; text-align:center;">
        <h1 style="margin:0; font-size:26px; color:#111827;">Welcome {{ $fullname }}</h1>
    </td>
</tr>

<tr>
    <td style="padding:0 40px 20px 40px; font-size:16px; color:#4b5563; text-align:center; line-height:1.6;">
        <p style="margin:0;">
            Thanks for joining us. Your account has been successfully created. Explore your dashboard and get started!
        </p>
    </td>
</tr>

<tr>
    <td style="text-align:center; padding:20px 40px 40px 40px;">
        <a href="https://yourdomain.com/dashboard" style="background:linear-gradient(90deg, #75d5fd, #3b82f6); color:#ffffff; text-decoration:none; padding:14px 32px; border-radius:8px; font-weight:600; font-size:16px; display:inline-block;">
            Go to Dashboard
        </a>
    </td>
</tr>

@endsection
