<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class WelcomeMarketplaceNotification extends Notification
{
    use Queueable;

    public function __construct()
    {
        $this->onQueue('notifications');
    }

    public function via(object $notifiable): array
    {
        return ['expo'];
    }

    public function toExpo(object $notifiable): array
    {
        return [
            'title' => 'Bienvenue sur Akevas ! ',
            'body' => 'Découvrez des milliers de boutiques uniques et faites vos premiers achats.',
            'subtitle' => 'Marketplace Décentralisée',
            //'sound' => true,
            'priority' => 'high',
            
            // 🔥 CATÉGORIE POUR LES BOUTONS (iOS)
            'categoryId' => 'welcome_category', // Doit correspondre à NOTIFICATION_CATEGORIES.WELCOME
            
            'data' => [
                'type' => 'welcome_marketplace',
                'route' => '/(home)/shop',
            ],
            
            // Configuration Android
            'android' => [
                'priority' => 'high',
                'notification_count' => 1,
                // Pour Android, on peut ajouter des actions via le canal
                'actions' => [
                    [
                        'action' => 'view_shops',
                        'title' => 'Voir les boutiques ️',
                    ],
                    [
                        'action' => 'explore_later',
                        'title' => 'Plus tard',
                    ],
                ],
            ],
            
            // Configuration iOS
            'ios' => [
                'categoryId' => 'welcome_category',
            ],
        ];
    }
}