<?php

namespace App\Notifications\Customer;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderCompletedNotification extends Notification 
{
    use Queueable;

    protected $order;

    /**
     * Create a new notification instance.
     */
    public function __construct($order)
    {
        $this->order = $order;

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

    public function toDatabase($notifiable)
    {
        return [
            'order_id' => $this->order->id,
            'duration' => $this->order->duration_of_delivery,
            'status' => 'completed',
            'message' => "Votre commande #{$this->order->id} a été livrée avec succès en {$this->order->duration_of_delivery}. Merci de votre confiance !",
            'type' => 'order_completed'
        ];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toExpo($notifiable)
    {
        return [
            'title' => 'Commande terminée ! ✅',
            'body' => "Votre commande #{$this->order->id} a été livrée avec succès. Merci de votre confiance !",
            'data' => [
                'type' => 'order_completed',
                'orderId' => (string) $this->order->id,
                'route' => '/orders/' . $this->order->id, // Deep link vers le détail ou l'historique
            ],
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
   
}
