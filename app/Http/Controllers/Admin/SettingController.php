<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Setting, MailSetting};
use App\Traits\{ImageTrait};

class SettingController extends Controller
{
    use ImageTrait;

    public function setting(Request $request)
    {
        $type = $request->type;

        if (!$type) {
            return back()->with('error', 'Type Not Found!');
        }

        $setting = Setting::firstOrCreate([]);
        $mailSetting = MailSetting::firstOrCreate([]);

        switch ($type) {
            case 'General Setting':

                $faviconName = $request->file('favicon')
                    ? $this->updateImage($request->file('favicon'), $setting->favicon, 'website/favicon/')
                    : $setting->favicon;

                $headerLogoName = $request->file('header_logo')
                    ? $this->updateImage($request->file('header_logo'), $setting->header_logo, 'website/header_logo/')
                    : $setting->header_logo;

                $footerLogoName = $request->file('footer_logo')
                    ? $this->updateImage($request->file('footer_logo'), $setting->footer_logo, 'website/footer_logo/')
                    : $setting->footer_logo;

                $setting->update([
                    'web_name' => $request->web_name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'content' => $request->content,
                    'footer_text' => $request->footer_text,
                    'address' => $request->address,
                    'favicon' => $faviconName,
                    'header_logo' => $headerLogoName,
                    'footer_logo' => $footerLogoName,
                ]);
                break;

            case 'Social Links':

                $setting->update([
                    'facebook' => $request->facebook,
                    'linkedin' => $request->linkedin,
                    'instagram' => $request->instagram,
                    'twitter' => $request->twitter,
                    'youtube' => $request->youtube,
                    'pinterest' => $request->pinterest,
                ]);
                break;

            case 'Email Setting':

                $mailSetting->update([
                    'mail_transport' => $request->mail_transport,
                    'mail_host' => $request->mail_host,
                    'mail_port' => $request->mail_port,
                    'mail_username' => $request->mail_username,
                    'mail_password' => $request->mail_password,
                    'mail_encryption' => $request->mail_encryption,
                    'mail_from' => $request->mail_from,
                ]);
                break;           
        }

        return back()->with('success', $type . ' Updated Successfully!');
    }
}
