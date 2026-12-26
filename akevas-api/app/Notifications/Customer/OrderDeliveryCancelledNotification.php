<?php

namespace App\Notifications\Customer;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderDeliveryCancelledNotification extends Notification
{
    use Queueable;

    public function __construct(protected $order) {}

    public function via(object $notifiable): array
    {
        return ['database', 'expo'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'order_id' => $this->order->id,
            'status' => 'pending',
            'title' => 'Livraison réassignée',
            'message' => "La livraison de votre commande #{$this->order->id} est en cours de réassignation à un autre livreur.",
            'type' => 'order_canceled',
        ];
    }

    public function toExpo(object $notifiable): array
    {
        return [
            'title' => 'Mise à jour de livraison',
            'body' => "Votre commande #{$this->order->id} va être réassignée à un autre livreur.",
            'data' => [
                'type' => 'order_canceled',
                'orderId' => (string) $this->order->id,
                'route' => '/orders/' . $this->order->id,
            ],
        ];
    }
}
