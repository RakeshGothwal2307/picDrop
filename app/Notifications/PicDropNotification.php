<?php

namespace App\Notifications;

use App\Mail\PicDropMailer;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class PicDropNotification extends Notification
{
    use Queueable;

    public $user;
    public $for;
    public $title;
    public $type;
    public $url;
    /**
     * Create a new notification instance.
     */
    public function __construct(
        $user,
        $for = 'user',
        $title = 'Welcome to PicDrop',
        $type = 'user_signup',
        $url = '#'
    ) {
        $this->user = $user;
        $this->for = $for;
        $this->title = $title;
        $this->type = $type;
        $this->url = $url;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via($notifiable)
    {

        if ($this->for === 'user') {
            return ['mail'];
        } elseif ($this->for === 'admin') {
            return ['database'];
        }

        return [];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        $data = [
            'fullname' => $this->user->firstname . ' ' . $this->user->lastname,
        ];
        return (new PicDropMailer('email.welcome', $data, 'Welcome to PicDrop'))
            ->to($this->user->email);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray($notifiable)
    {
        return [
            'title' => $this->title,
            'message' => $this->user->firstname . ' ' . $this->user->lastname . ' signed up.',
            'user_id' => $this->user->id,
            'type' => $this->type,
            'url' => $this->url,
        ];
    }
}
