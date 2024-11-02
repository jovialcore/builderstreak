<?php

namespace App\Notifications;

use App\Models\Streak;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StreakNotifications extends Notification implements ShouldQueue
{
    use Queueable;

    const STREAK_STREAK_URL = "streak/view/";

    /**
     * Create a new notification instance.
     */
    public function __construct(protected Streak $streak)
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
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {

        $startDate = $this->formatDateForHumans($this->streak->start_date);
        $endDate = $this->formatDateForHumans($this->streak->end_date);

        return (new MailMessage)
            ->subject('Whoohs! Your created a Streak 🚀')
            ->line("You set your streak to begin at $startDate. And should end on $endDate. Awesome")
            ->line('You could see how your streak is performing and manage them here:')
            ->action('See Streak analysis ', url('/' . $this->getUrlForSreakStats()))
            ->line('Thank you for using builderstreak');
    }


    private  function formatDateForHumans(string $date): string
    {
        return Carbon::parse($date)->diffForHumans();
    }

    private function getUrlForSreakStats()
    {
        return  self::STREAK_STREAK_URL . $this->streak->url_slug;
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $startDate = $this->formatDateForHumans($this->streak->start_date);
        $endDate = $this->formatDateForHumans($this->streak->end_date);

        return [
            'title' => 'New streak created',
            'body' => "You set your streak to begin at $startDate. And should end on $endDate."
        ];
    }
}
