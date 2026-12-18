<?php

namespace Tests\Unit;

use App\Broadcasting\ExpoPushChannel;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ExpoPushChannelTest extends TestCase
{
    public function test_it_sends_expo_push_notification_with_payload(): void
    {
        Http::fake();

        $notifiable = new class {
            public $id = 42;
            public $expo_push_token = 'ExponentPushToken[abc123]';
        };

        $notification = new class extends Notification {
            public function toExpo($notifiable): array
            {
                return [
                    'title' => 'Bonjour',
                    'body' => 'Message test',
                    'sound' => 'default',
                    'data' => ['order_id' => 7],
                ];
            }
        };

        $channel = new ExpoPushChannel();
        $result = $channel->send($notifiable, $notification);

        Http::assertSent(function ($request) {
            $payload = $request->data();

            return $request->url() === 'https://exp.host/--/api/v2/push/send'
                && $payload['to'] === 'ExponentPushToken[abc123]'
                && $payload['title'] === 'Bonjour'
                && $payload['body'] === 'Message test';
        });

        $this->assertIsArray($result);
        $this->assertSame('Bonjour', $result['title']);
    }
}
