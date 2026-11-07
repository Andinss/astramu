<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\File;

class ForgotPassword extends Notification
{
    use Queueable;

    /**
     * Token reset password yang dibuat oleh password broker.
     */
    public string $token;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $token)
    {
        $this->token = $token;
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
     public function toMail($notifiable): MailMessage
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        $message = (new MailMessage)
            ->subject('Reset Password - AstraMU')
            ->greeting('Halo!')
            ->line('Kamu menerima email ini karena kami menerima permintaan reset password untuk akun AstraMU milikmu.')
            ->action('Reset Password', $url)
            ->line('Link reset password ini akan kadaluarsa dalam '.config('auth.passwords.users.expire').' menit.')
            ->line('Jika kamu tidak meminta reset password, abaikan email ini.')
            ->salutation('Salam, AstraMU');

        // Lampirkan logo sebagai inline attachment agar tetap tampil walau
        // email dibuka di perangkat yang tidak bisa mengakses APP_URL (localhost).
        $logoPath = public_path('logo/logo.png');

        if (File::exists($logoPath)) {
            $message->attachData(File::get($logoPath), 'astramu-logo.png', [
                'mime' => 'image/png',
            ]);
        }

        return $message;
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
        
        ];
    }
}
