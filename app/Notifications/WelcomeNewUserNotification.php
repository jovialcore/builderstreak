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
            ->greeting('Hi 👋 , ' . $notifiable->name)
            ->subject('Welcome to Builder-Streak! 🐾')
            ->line('Welcome to Builder-Streak! 🐾 and we are excited to see what you create or share.')
            ->line('Now you can start tracking, sharing, and celebrating your creative progress.')
            ->action('Start building', url('/streak/create'))
            ->line("Your builderStreak (bds) username, {$notifiable->bds_username}, has been created and can be changed from your profile as you wish.")
            ->line("Thank you for joining Builder-Streak!");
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
