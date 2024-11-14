<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeNewUserNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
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
            ->subject('Welcome to Builder-Streak!')
            ->line('Welcome to Builder-Streak!')
            ->line("We’re thrilled to have you on board as you document your building journey.")
            ->line("Your username, {$notifiable->username}, has been created.")
            ->line('Now you can start tracking, sharing, and celebrating your creative progress.')
            ->action('Start Your Streak', url('/your-streak-page'))
            ->line("If you'd like, you can also change your username [here](your-link-to-change-username).")
            ->line("Thank you for joining Builder-Streak, and we look forward to seeing the trail you’ll leave!");
    }



    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
