<?php

namespace App\Support;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Notification as Notify;

/**
 * Sends an email without letting a mail problem (wrong SMTP settings, mail server down) break the page.
 * The failure is written to the log, and the caller can tell the person it was not sent.
 */
class SafeMail
{
    public static bool $lastFailed = false;

    /**
     * Send after the page has answered, so the person isn't kept waiting on the mail server.
     * A failure is still only logged.
     */
    public static function later(?string $address, Notification $notification): void
    {
        if ($address) {
            \Illuminate\Support\defer(fn () => self::to($address, $notification));
        }
    }

    public static function to(?string $address, Notification $notification): bool
    {
        self::$lastFailed = false;
        if (! $address) {
            return false;
        }
        try {
            Notify::route('mail', $address)->notify($notification);

            return true;
        } catch (\Throwable $e) {
            report($e);
            self::$lastFailed = true;

            return false;
        }
    }
}
