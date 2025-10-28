<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendPasswordResetOtp extends Notification
{
    use Queueable;

    use Queueable;

    public $otp;

    public function __construct($otp)
    {
        $this->otp = $otp;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Your Password Reset OTP')
            ->line('Your OTP for password reset is:')
            ->line('**' . $this->otp . '**')
            ->line('This OTP will expire in 15 minutes.')
            ->line('If you did not request a password reset, no further action is required.');
    }

    // For API responses if needed
    public function toArray($notifiable)
    {
        return [
            'otp' => $this->otp,
            'expires_in' => 900
        ];
    }
}
