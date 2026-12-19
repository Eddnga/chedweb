<?php

namespace App\Notifications;

use App\Models\Enquiry;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewEnquiry extends Notification
{
    public function __construct(public Enquiry $enquiry) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $e = $this->enquiry;
        $mail = (new MailMessage)
            ->subject('New request: ' . ($e->need ?: 'website') . ' from ' . $e->name)
            ->greeting('New request on chedcodes.com')
            ->line("**{$e->name}**" . ($e->need ? " wants: {$e->need}" : ''))
            ->line('Phone: ' . ($e->phone ?: '—') . ' · Email: ' . ($e->email ?: '—'));
        if ($e->message) {
            $mail->line('"' . $e->message . '"');
        }
        if ($wa = $e->whatsappUrl()) {
            $mail->line("[Reply on WhatsApp]({$wa})");
        }
        if ($e->email) {
            $mail->replyTo($e->email, $e->name);
        }

        return $mail->action('Open in the admin', route('admin.enquiries.show', $e));
    }
}
