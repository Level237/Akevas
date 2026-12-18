<?php

namespace App\Notifications\Customer;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderInProgressNotification extends Notification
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

    /**
     * Get the mail representation of the notification.
     */
    public function toDatabase($notifiable)
    {
        // Récupérer le nom du premier produit pour le résumé (ajuste selon ta relation Order -> Product)
        $productName = 'votre commande';
        if ($this->order->product) {
            $productName = $this->order->product->product_name ?? $productName;
        }

        return [
            'order_id' => $this->order->id,
            'status' => 'in_progress',
            'message' => "La préparation de votre commande #{$this->order->id} a commencé.",
            'type' => 'order_in_progress'
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
   public function toExpo($notifiable)
    {
        $productName = 'votre article';
        if ($this->order->product) {
            $productName = $this->order->product->product_name ?? $productName;
        }

        return [
            'title' => 'Commande en cours de préparation ! 📦',
            'body' => "Le vendeur prépare actuellement votre commande. Restez à l'affût pour les prochaines mises à jour !",
            'data' => [
                'type' => 'order_in_progress',
                'orderId' => (string) $this->order->id,
                'route' => '/orders/' . $this->order->id, // Deep link vers le détail
            ],
        ];
    }
}
