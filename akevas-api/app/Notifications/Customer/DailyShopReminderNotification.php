<?php

namespace App\Notifications\Customer;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DailyShopReminderNotification extends Notification 
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    protected string $timeOfDay;

    public function __construct(string $timeOfDay)
    {
        $this->timeOfDay = $timeOfDay; // 'morning', 'afternoon', ou 'evening'
        
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'expo'];
    }

    public function toDatabase(object $notifiable): array
    {
        $expo = $this->toExpo($notifiable);

        return [
            'title' => $expo['title'],
            'message' => $expo['body'],
            'type' => 'daily_shop_reminder',
        ];
    }

    /**
     * Get the mail representation of the notification.
     */
   public function toExpo($notifiable): array
    {
        // Messages adaptés au moment de la journée
        $messages = [
            'morning' => [
                'title' => 'Bonjour ! ☀️',
                'body' => 'Besoin de bons vêtements pour préparer votre journée ? Faites-le avec style sur Akevas !',
            ],
            'afternoon' => [
                'title' => 'Pause de 15h ? ☕',
                'body' => 'Découvrez les nouvelles boutiques et les pépites du jour qui viennent d\'arriver sur Akevas !',
            ],
            'evening' => [
                'title' => 'Bonne soirée ! 🌙',
                'body' => 'Détendez-vous et explorez nos meilleures offres du soir. Votre prochain coup de cœur vous attend sur Akevas.',
            ]
        ];

        $content = $messages[$this->timeOfDay] ?? $messages['afternoon'];

        return [
            'title' => $content['title'],
            'body' => $content['body'],
            'priority' => 'high',
            'data' => [
                'type' => 'daily_shop_reminder',
                'route' => '/(home)/shop', // Redirection vers la liste des boutiques
            ],
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    
}
