<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{$setting->web_name ?? 'Admin'}} - @yield('title', 'Welcome')</title>
</head>
<body style="margin:0; padding:0; background:#f3f4f6; font-family:'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="padding:50px 0;">
        <tr>
            <td align="center">

                <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:14px; box-shadow:0 4px 20px rgba(0,0,0,0.06); overflow:hidden;">

                    <tr>
                        <td style="padding:30px; text-align:center; background:linear-gradient(90deg, #75d5fd, #3b82f6);">
                            <img src="{{ $setting && $setting->header_logo ? asset('storage/website/header_logo/' . $setting->header_logo) : asset('website/header_logo/header_logo.png') }}" alt="Company Logo" style="height:42px;">
                        </td>
                    </tr>

                     @yield ("content")
                    

                    <tr>
                        <td style="padding:0 40px;">
                            <hr style="border:none; border-top:1px solid #e5e7eb;">
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:30px 40px; background-color:#f9fafb; text-align:center; font-size:13px; color:#9ca3af;">
                            &copy; {{ now()->year }} {{$setting->web_name ?? 'Admin'}} · All rights reserved<br>
                            {{ $setting->address ?? '123 Main St, Anytown, USA' }}<br>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
