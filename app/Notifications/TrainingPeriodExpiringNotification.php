<?php

namespace App\Notifications;

use App\Models\Enrollment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TrainingPeriodExpiringNotification extends Notification
{
    use Queueable;

    public function __construct(public Enrollment $enrollment) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $enrollment = $this->enrollment;
        $deadline = $enrollment->expectedCompletionDate()->format('Y-m-d');

        return (new MailMessage)
            ->subject("Training period ending soon: {$enrollment->student->name}")
            ->greeting('Training Period Ending Soon')
            ->line("{$enrollment->student->name}'s training period for {$enrollment->course->name} ends on {$deadline}.")
            ->line("Days completed: {$enrollment->attendedDays()} of {$enrollment->course->totalTrainingDays()}.")
            ->action('View Student', route('students.show', $enrollment->student_id));
    }
}
