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

    const STREAK_VIEW_PATH = "streak/view/";

    public function __construct(protected Streak $streak) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $startDate = Carbon::parse($this->streak->start_date)->format('F j, Y');
        $endDate = Carbon::parse($this->streak->end_date)->format('F j, Y');

        return (new MailMessage)
            ->subject('🎉 New Streak Created! - BuilderStreak')
            ->view('Notifications.streak-created', [
                'notifiable' => $notifiable,
                'startDate' => $startDate,
                'endDate' => $endDate,
                'url' => $this->getStreakViewUrl(),
            ]);
    }
    private function getStreakViewUrl(): string
    {
        return self::STREAK_VIEW_PATH . $this->streak->url_slug;
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => '🎉 New Streak Created!',
            'body' => sprintf(
                'New streak scheduled for %s to %s',
                Carbon::parse($this->streak->start_date)->format('M j'),
                Carbon::parse($this->streak->end_date)->format('M j')
            )
        ];
    }
}
