@extends('email.layout')
@section('title','Two-Factor Authentication')
@section('content')
<tr>
    <td style="padding:40px 40px 10px 40px; text-align:center;">
        <h1 style="margin:0; font-size:26px; color:#111827;">Two-Factor Authentication</h1>
    </td>
</tr>
<tr>
    <td style="padding:0 40px 10px 40px; font-size:16px; color:#4b5563; text-align:center; line-height:1.6;">
        <p style="margin:0;">Use the 6-digit code below to log in to your account:</p>
    </td>
</tr>
<tr>
    <td style="text-align:center; padding:10px 40px 20px 40px;">
        <div style="font-size:28px; font-weight:bold; color:#75d5fd; letter-spacing:4px;">823761</div>
        <p style="color:#6b7280; font-size:14px; margin-top:10px;">This code will expire in 10 minutes.</p>
    </td>
</tr>
@endsection
