<?php

namespace App\Notifications\Admin;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BroadcastNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */

     protected string $title;
    protected string $body;
    protected ?string $route;
    protected ?string $image;

    public function __construct(string $title, string $body, ?string $route = null, ?string $image = null)
    {
        $this->title = $title;
        $this->body = $body;
        $this->route = $route;
        $this->image = $image;
        $this->onQueue('notifications');
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['expo'];
    }

    public function toExpo($notifiable): array
    {
        $payload = [
            'title' => $this->title,
            'body' => $this->body,
            'priority' => 'high',
            'data' => [
                'type' => 'admin_broadcast',
            ],
        ];

        if ($this->route) {
            $payload['data']['route'] = $this->route;
        }

        return $payload;
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->line('The introduction to the notification.')
                    ->action('Notification Action', url('/'))
                    ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
