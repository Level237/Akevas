<?php

namespace App\Notifications\Customer;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderTakenNotification extends Notification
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
            'status' => 'in_progress',
            'title' => 'Livreur en route',
            'message' => "Un livreur a pris en charge votre commande #{$this->order->id}. Elle est en cours d'acheminement.",
            'type' => 'order_taken',
        ];
    }

    public function toExpo(object $notifiable): array
    {
        return [
            'title' => 'Livreur en route',
            'body' => "Votre commande #{$this->order->id} a été prise en charge par un livreur.",
            'data' => [
                'type' => 'order_taken',
                'orderId' => (string) $this->order->id,
                'route' => '/orders/' . $this->order->id,
            ],
        ];
    }
}
