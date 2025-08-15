@extends('email.layout')
@section('title','Contact Us Message')
@section('content')
<tr>
    <td style="padding:40px 40px 10px 40px; text-align:center;">
        <h1 style="margin:0; font-size:26px; color:#111827;">Contact Us Message</h1>
    </td>
</tr>

<tr>
    <td style="padding:0 40px 10px 40px; font-size:16px; color:#4b5563; line-height:1.6;">
        <p><strong>Name:</strong> {{ $data['name'] }}</p>
        <p><strong>Email:</strong> {{ $data['email'] }}</p>
        <p><strong>Message:</strong></p>
        <p style="background: #f8f8f8; padding: 15px; border-left: 4px solid #75d5fd; border-radius: 4px;">
            {{ $data['message'] }}
        </p>
        <p style="color: #9ca3af; font-size: 14px;">This message was sent from the contact form on your website.</p>
    </td>
</tr>
@endsection
