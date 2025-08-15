<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\Admin;
use App\Notifications\PicDropNotification;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class PicDropNotifications implements ShouldQueue
{
    use Queueable;

    public $user;
    public $title;
    public $type;
    public $url;

    /**
     * Create a new job instance.
     */
    public function __construct(User $user, $title = 'Welcome to PicDrop', $type = 'user_signup', $url = "#")
    {
        $this->user = $user;
        $this->title = $title;
        $this->type = $type;
        $this->url = $url;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // 1. Send Welcome Email
        $this->user->notify(new PicDropNotification($this->user, 'user'));

        // 2. Save Notification for Admin
        $admin = Admin::first();
        if ($admin) {
            $admin->notify(new PicDropNotification(
                $this->user,
                'admin',
                $this->title,
                $this->type,
                $this->url
            ));
        }
    }
}
