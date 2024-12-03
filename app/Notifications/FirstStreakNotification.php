<?php

namespace App\Notifications;

use App\Models\Streak;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class FirstStreakNotification extends Notification implements ShouldQueue
{
    use Queueable;

    const DASHBORD_URL = 'streak/view/';

    /**
     * Create a new notification instance.
     */
    public function __construct(protected Streak $streak)
    {

        // $this->onConnection('redis');

        // $this->onQueue('emails');
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->greeting('Hi 👋 , ' . $notifiable->name)
            ->subject('Your First Trail on Builder-Streak! 🐾')
            ->line('Hey, we noticed you’ve shared your first trail (post). 🎉 That’s amazing!')
            ->line('We’re excited to see you continue sharing your creative progress and inspiring others along the way.')
            ->action('View Your Trail', url(self::DASHBORD_URL . $this->streak->url_slug))
            ->line('Keep building, keep sharing, and let’s celebrate your journey together!')
            ->line('Thank you for being a part of Builder-Streak!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'You’ve shared your first trail (post) on Builder-Streak!',
            'action_url' => url(self::DASHBORD_URL  . $this->streak->url_slug),
        ];
    }
}
