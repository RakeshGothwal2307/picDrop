<?php

namespace App\Providers;

use App\Models\Setting;
use App\Models\MailSetting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Custom Blade directives
        Blade::if('admin', function () {
            return auth()->guard('admin')->check();
        });

        Blade::if('user', function () {
            return auth()->guard('user')->check();
        });

        // View Composer to share settings across views
        View::composer('*', function ($view) {
            $setting = Setting::first();
            $view->with(['setting' => $setting]);
        });

        // Mail Configuration from MailSetting
        $mailsetting = MailSetting::first();

        if ($mailsetting) {
            $setting = Setting::first();
            $data = [
                'driver'            => $mailsetting->mail_transport,
                'host'              => $mailsetting->mail_host,
                'port'              => $mailsetting->mail_port,
                'encryption'        => $mailsetting->mail_encryption,
                'username'          => $mailsetting->mail_username,
                'password'          => $mailsetting->mail_password,
                'from'              => [
                    'address' => $mailsetting->mail_from,
                    'name'    => $setting->web_name ?? 'Admin-Panel',
                ]
            ];
            Config::set('mail', $data);
        }
    }
}
