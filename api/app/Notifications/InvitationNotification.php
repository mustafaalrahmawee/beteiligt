<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Carbon;
use SensitiveParameter;

/**
 * Die Einladung, mit der ein neuer Benutzer sein erstes Passwort setzt.
 *
 * Sie geht im selben Aufruf hinaus, nicht über die Warteschlange: Bestätigt wird erst, wenn sie verschickt ist.
 */
class InvitationNotification extends Notification
{
    public function __construct(
        #[SensitiveParameter] public string $token,
        public Carbon $expiresAt,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(User $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        // Reiner Text statt der fertigen Vorlage: Diese ist zum Teil englisch und enthält einen Link auf die API.
        return (new MailMessage)
            ->subject(__('invitation.subject'))
            ->text('mail.invitation', [
                'name' => $notifiable->name,
                'email' => $notifiable->email,
                'token' => $this->token,
                'end' => $this->expiresAt->copy()->timezone('Europe/Berlin')->isoFormat('DD.MM.YYYY [um] HH:mm [Uhr]'),
                'minLength' => config('auth.password_min_length'),
                'adminEmail' => config('auth.admin_email'),
            ]);
    }
}
