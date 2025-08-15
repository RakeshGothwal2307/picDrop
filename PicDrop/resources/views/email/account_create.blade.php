@extends('email.layout')
@section('title','Account Created')
@section('content')
<tr>
    <td style="padding:40px 40px 10px 40px; text-align:center;">
        <h1 style="margin:0; font-size:26px; color:#111827;">Account Created</h1>
    </td>
</tr>
<tr>
    <td style="padding:0 40px 20px 40px; font-size:16px; color:#4b5563; text-align:center; line-height:1.6;">
        <p style="margin:0;">Your account has been created successfully. You can now log in and start using our services.</p>
    </td>
</tr>
<tr>
    <td style="text-align:center; padding:20px 40px 40px 40px;">
        <a href="https://yourdomain.com/login" style="background:linear-gradient(90deg, #75d5fd, #3b82f6); color:#ffffff; padding:14px 32px; border-radius:8px; font-weight:600; font-size:16px; display:inline-block; text-decoration:none;">Login Now</a>
    </td>
</tr>
@endsection
