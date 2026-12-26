<?php

namespace App\Notifications\Customer;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class WelcomeCustomerNotification extends Notification
{
    use Queueable;

    public function via(object $notifiable): array
    {
        return ['database', 'expo'];
    }

    public function toDatabase(object $notifiable): array
    {
        $name = $notifiable->userName ?? $notifiable->firstName ?? 'cher client';

        return [
            'title' => 'Bienvenue sur Akevas',
            'message' => "Ravi de vous compter parmi nous, {$name}. Découvrez des centaines de boutiques locales et suivez vos commandes ici.",
            'type' => 'welcome_customer',
        ];
    }

    public function toExpo(object $notifiable): array
    {
        return [
            'title' => 'Bienvenue sur Akevas !',
            'body' => 'Découvrez nos boutiques locales et profitez de vos premiers achats.',
            'data' => [
                'type' => 'welcome_customer',
                'route' => '/(home)/shop',
            ],
        ];
    }
}
